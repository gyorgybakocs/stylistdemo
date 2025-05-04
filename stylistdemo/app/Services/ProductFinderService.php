<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Tag;
use App\Models\Category;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Collection;

class ProductFinderService
{
    private const WEIGHTS = [
        'item' => 2.5, 'brand' => 2.0, 'color' => 1.5, 'material' => 1.2,
        'pattern' => 1.1, 'style' => 1.0, 'fit' => 1.0, 'detail' => 0.8,
        'season' => 0.5,
    ];
    private const DEFAULT_RESULTS_PER_ITEM = 2;
    private array $categorySlugToIdMap = [];

    /**
     * Finds relevant products for extracted items, calculates exact relevance percentage.
     */
    public function findProductsByExtractedItems(array $extractedItems, ?string $gender = null, int $limitPerItem = self::DEFAULT_RESULTS_PER_ITEM): array
    {
        Log::debug('[ProductFinderService] Starting search.', ['item_count' => count($extractedItems), 'gender' => $gender, 'limit_per_item' => $limitPerItem]);
        Log::debug('[ProductFinderService] Extracted Items:', $extractedItems);

        if (empty($this->categorySlugToIdMap)) {
            $this->categorySlugToIdMap = Category::pluck('id', 'slug')->toArray();
        }

        $results = [];

        foreach ($extractedItems as $item) {
            $itemName = $item['item'] ?? null;
            $categorySlug = $item['category'] ?? null;

            if (!$itemName || !$categorySlug || !isset($this->categorySlugToIdMap[$categorySlug])) {
                Log::warning("[ProductFinderService] Invalid item data or category slug not found.", ['item' => $item]);
                $results[$itemName ?? 'unknown'] = [];
                continue;
            }
            $targetCategoryId = $this->categorySlugToIdMap[$categorySlug];

            $relevantTagsForItem = $this->extractAndWeightTagsForItem($item);
            Log::debug("[ProductFinderService] Relevant tags for '{$itemName}':", $relevantTagsForItem);

            $maxPossibleScore = max(1.0, array_sum(array_column($relevantTagsForItem, 'weight')));
            Log::debug("[ProductFinderService] Max possible score for '{$itemName}': {$maxPossibleScore}");

            $foundProducts = $this->searchAndRankProducts(
                $targetCategoryId,
                $gender,
                $relevantTagsForItem,
                $maxPossibleScore,
                $limitPerItem * 5
            );
            Log::debug("[ProductFinderService] Found candidates for '{$itemName}'", ['count' => count($foundProducts)]);

            $results[$itemName] = array_slice($foundProducts, 0, $limitPerItem);
            Log::debug("[ProductFinderService] Final top products for '{$itemName}':", ['count' => count($results[$itemName])]);
        }

        Log::info('[ProductFinderService] Product search finished.', ['result_keys' => array_keys($results)]);
        return $results;
    }

    /**
     * Extracts relevant tags and weights from a single item.
     */
    private function extractAndWeightTagsForItem(array $item): array
    {
        $relevantTags = [];
        $addedTagIds = [];
        $attributesToProcess = [
            'color' => 'color', 'style' => 'style', 'material' => 'material',
            'fit' => 'fit', 'pattern' => 'pattern', 'detail' => 'detail',
            'brand' => 'brand', 'season' => 'season'
        ];

        foreach ($attributesToProcess as $itemKey => $tagType) {
            if (!empty($item[$itemKey])) {
                $this->addTagsByName($relevantTags, $addedTagIds, $item[$itemKey], $tagType);
            }
        }
        return $relevantTags;
    }

    /**
     * Adds tag info based on name and type, checking synonyms.
     */
    private function addTagsByName(array &$relevantTags, array &$addedTagIds, string $nameToSearch, string $tagType): void
    {
        Log::debug("[ProductFinderService::addTagsByName] ----------------------------------------------------------->>>>> ", $relevantTags);

        $normalizedName = mb_strtolower(trim($nameToSearch), 'UTF-8');
        if (empty($normalizedName)) return;

        $tags = Tag::where('type', $tagType)
            ->where(function ($q) use ($normalizedName) {
                $q->where('name', $normalizedName)
                    ->orWhereHas('synonyms', fn ($sq) => $sq->where('synonym', $normalizedName));
            })
            ->get();

        foreach ($tags as $tag) {
            if (!isset($addedTagIds[$tag->id])) {
                $weight = self::WEIGHTS[$tagType] ?? 1.0;
                $relevantTags[] = ['id' => $tag->id, 'type' => $tagType, 'weight' => $weight];
                $addedTagIds[$tag->id] = true;
                Log::debug("[ProductFinderService::addTagsByName] Added tag.", ['tag' => $tag->name, 'type' => $tagType, 'weight' => $weight]);
            }
        }
    }

    /**
     * Searches, ranks products, and calculates relevance percentage.
     */
    private function searchAndRankProducts(int $categoryId, ?string $gender, array $relevantTags, float $maxPossibleScore, int $limit = 50): array
    {
        $query = Product::with(['tags', 'category'])
            ->where('category_id', $categoryId)
            ->where('available', true);

        if ($gender && in_array($gender, ['male', 'female'])) {
            $query->where(fn($q) => $q->where('gender', $gender)->orWhere('gender', 'unisex'));
        }

        if (empty($relevantTags) || $maxPossibleScore <= 0) {
            Log::warning("[ProductFinderService::searchAndRank] No tags or invalid max score.", ['category_id' => $categoryId]);
            return [];
        }

        $tagWeights = array_column($relevantTags, 'weight', 'id');
        $tagIds = array_keys($tagWeights);
        $scoreCases = [];
        foreach ($tagWeights as $tagId => $weight) {
            $numericWeight = floatval($weight);
            $scoreCases[] = "WHEN pt.tag_id = {$tagId} THEN {$numericWeight} * COALESCE(pt.relevance_score, 1.0)";
        }
        $scoreSql = "COALESCE(SUM(CASE " . implode(" ", $scoreCases) . " ELSE 0 END), 0)";

        $query->leftJoin('product_tags as pt', function ($join) use ($tagIds) {
            $join->on('products.id', '=', 'pt.product_id')
                ->whereIn('pt.tag_id', $tagIds);
        })
            ->select('products.*', DB::raw("{$scoreSql} as match_score"))
            ->groupBy('products.id')
            ->orderByDesc('match_score')
            ->orderByDesc('products.created_at');

        Log::debug('[ProductFinderService::searchAndRank] Executing query.', ['category_id' => $categoryId, 'tag_count' => count($tagIds), 'limit' => $limit, 'max_score' => $maxPossibleScore]);

        $products = $query->limit($limit)->get();

        $processedProducts = $products->map(function ($product) use ($maxPossibleScore) {
            $score = (float) $product->match_score;
            $percentage = $maxPossibleScore > 0 ? min(100.0, max(0.0, ($score / $maxPossibleScore) * 100.0)) : 0.0;
            $score_0_5 = round($percentage / 20.0, 1);

            $product->max_possible_score = $maxPossibleScore;
            $product->relevance_percentage = round($percentage);
            $product->relevance_0_5 = $score_0_5;
            return $product;
        });

        return $processedProducts->all();
    }

}
