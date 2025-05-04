<?php

namespace App\Services;

use App\Models\Tag;
use App\Models\Category;
use App\Models\TagPrefix;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\Collection;

class ClothingExtractorService
{
    private Collection $subCategories;
    private Collection $tags;
    private Collection $prefixesHu;

    public function __construct()
    {
        $this->subCategories = Category::whereNotNull('parent_id')
            ->with('parent')
            ->orderByRaw('LENGTH(name) DESC')
            ->get();

        $this->tags = Tag::with('synonyms')->get();
        $this->prefixesHu = TagPrefix::where('language', 'hu')->where('type', 'color')->get();
    }

    /**
     * @param string $text
     * @return string
     */
    private function normalizeText(string $text): string
    {
        $text = trim($text);
        $text = mb_strtolower($text, 'UTF-8');
        $text = preg_replace('/[,\\"();:]/', '', $text);
        $text = \Normalizer::normalize($text, \Normalizer::FORM_D);
        $text = preg_replace('/\p{M}/u', '', $text);
        return $text;
    }

    /**
     * @param string $text
     * @return array
     */
    public function extractClothingItems(string $text): array
    {
        Log::info("[ClothingExtractor] Starting extraction (RECOMMENDED ONLY mode).", ['input_length' => mb_strlen($text)]);
        Log::debug("[ClothingExtractor] Full input text:", ['text' => $text]);

        $results = [];

        $textParts = preg_split('/\\s*-{3,}\\s*/', $text, 2);

        if (count($textParts) === 2 && !empty(trim($textParts[1]))) {
            $recommendedText = trim($textParts[1]);
            Log::info("[ClothingExtractor] Found '---' separator. Processing ONLY the text after it.");
            Log::debug("[ClothingExtractor] Recommended Text Section:", ['text' => $recommendedText]);

            $lines = preg_split('/\\n\\s*(?=•)/', $recommendedText, -1, PREG_SPLIT_NO_EMPTY);

            if (!empty($lines) && !str_starts_with(trim($lines[0]), '•')) {
                Log::debug("[ClothingExtractor] Ignoring potential heading before list: " . $lines[0]);
                array_shift($lines);
            }

            Log::info("[ClothingExtractor] Recommended text split into potential list items.", ['count' => count($lines)]);

            foreach ($lines as $line) {
                $line = trim($line);
                $line = preg_replace('/^[\*\•\s\[]+/', '', $line);
                $line = trim(preg_replace('/\]$/', '', $line));

                if (empty($line)) continue;

                $this->processLineItem($line, $results);

            }

        } else {
            Log::warning("[ClothingExtractor] Could not find '---' separator or text after it is empty. No items will be extracted.");
            return [];
        }

        Log::debug("[ClothingExtractor] Initial extraction complete (recommended only).", ['count' => count($results)]);
        Log::debug("[ClothingExtractor] Results BEFORE merge:", ['results' => $results]);

        $mergedResults = $this->mergeDuplicateItems($results);
        Log::debug("[ClothingExtractor] Merging duplicates complete.", ['merged_count' => count($mergedResults)]);
        Log::debug("[ClothingExtractor] Results AFTER merge:", ['merged_results' => $mergedResults]);

        $overriddenResults = [];
        foreach ($mergedResults as $key => $itemDetails) {
            $currentItem = $itemDetails;
            $modified = false;
            $overrideLog = [];

            if ($currentItem['item'] === 'Bakancs') {
                if ($currentItem['material_en'] === 'denim') {
                    $currentItem['material'] = null; $currentItem['material_en'] = null;
                    $overrideLog[] = "Reset 'denim' material"; $modified = true;
                }
                if ($currentItem['fit'] !== null) {
                    $currentItem['fit'] = null; $currentItem['fit_en'] = null;
                    $overrideLog[] = "Reset fit"; $modified = true;
                }
                if ($currentItem['detail'] === 'vékony') {
                    $currentItem['detail'] = null; $currentItem['detail_en'] = null;
                    $overrideLog[] = "Reset 'vékony' detail"; $modified = true;
                }
            }
            if ($currentItem['item'] === 'Öv') {
                if ($currentItem['fit'] !== null) {
                    $currentItem['fit'] = null; $currentItem['fit_en'] = null;
                    $overrideLog[] = "Reset fit"; $modified = true;
                }
            }
            if ($currentItem['item'] === 'Póló' && $currentItem['material_en'] === 'denim') {
                $currentItem['material'] = null; $currentItem['material_en'] = null;
                $overrideLog[] = "Reset 'denim' material"; $modified = true;
            }
            if ($currentItem['item'] === 'Ing' && $currentItem['material_en'] === 'wool') {
                $currentItem['material'] = null; $currentItem['material_en'] = null;
                $overrideLog[] = "Reset 'wool' material"; $modified = true;
            }
            if ($currentItem['item'] === 'Farmerdzseki' && $currentItem['material_en'] === 'leather') {
                $currentItem['material'] = null; $currentItem['material_en'] = null;
                $overrideLog[] = "Reset 'leather' material"; $modified = true;
            }
            if (($currentItem['item'] === 'Bőrdzseki' || $currentItem['item'] === 'Dzseki') && $currentItem['fit_en'] === 'skinny fit') {
                $currentItem['fit'] = 'szerelt';
                $currentItem['fit_en'] = 'fitted';
                $overrideLog[] = "Changed 'skinny fit' to 'fitted' based on 'testhezálló'"; $modified = true;
            }

            if ($modified) {
                Log::debug("[ClothingExtractor][Override] Applied for item '{$currentItem['item']}'.", ['rules_triggered' => $overrideLog, 'final_item' => $currentItem]);
            }
            $overriddenResults[] = $currentItem;
        }
        Log::debug("[ClothingExtractor] Overrides applied post-merge.", ['final_count' => count($overriddenResults)]);

        $finalResults = array_filter($overriddenResults, function($item) {
            $itemName = $item['item'];
            $itemsToCheck = ['Kalap', 'Sál', 'Óra', 'Cipő', 'Zsebkendő'];
            if (in_array($itemName, $itemsToCheck)) {
                $hasAttributes = false;
                foreach ($item as $key => $value) {
                    if (!in_array($key, ['item', 'item_en', 'category', 'category_name', 'is_recommended']) && $value !== null) {
                        $hasAttributes = true; break;
                    }
                }
                if (!$hasAttributes) {
                    Log::warning("[ClothingExtractor] Filtering out '{$itemName}' with no specific attributes.");
                    return false;
                }
            }
            return true;
        });

        Log::info("[ClothingExtractor] Extraction finished.", ['final_item_count' => count($finalResults)]);
        return array_values($finalResults);
    }


    /**
     * @param string $line
     * @param array $results
     * @return void
     */
    private function processLineItem(string $line, array &$results): void
    {
        $normalizedLine = $this->normalizeText($line);
        Log::debug("[ClothingExtractor][processLineItem] Processing line.", ['line' => $normalizedLine]);

        $foundItemForThisLine = false;

        foreach ($this->subCategories as $subCategory) {
            if ($foundItemForThisLine) break;

            $itemNameHu = $subCategory->name;
            $itemNameEn = $subCategory->name_en;
            $itemNameHuNorm = $this->normalizeText($itemNameHu);
            $itemNameEnNorm = !empty($itemNameEn) ? $this->normalizeText($itemNameEn) : '';

            if (empty($itemNameHuNorm) || mb_strlen($itemNameHuNorm) < 2) continue;

            $foundInHu = false;
            $foundInEn = false;

            if ($subCategory->slug === 'chino') {
                Log::debug("[Extractor Debug] Checking for Chino ('{$itemNameHuNorm}') in line: '{$normalizedLine}'");
                $containsResult = str_contains($normalizedLine, $itemNameHuNorm);
                Log::debug("[Extractor Debug] str_contains result for chino: " . ($containsResult ? 'true' : 'false'));
                $matchResult = preg_match('/\b' . preg_quote($itemNameHuNorm, '/') . '\b/u', $normalizedLine);
                Log::debug("[Extractor Debug] preg_match result for chino: " . ($matchResult ? 'true' : 'false'));
                $foundInHu = (bool) $matchResult;
            } else {
                $foundInHu = preg_match('/\b' . preg_quote($itemNameHuNorm, '/') . '\b/u', $normalizedLine);
            }

            if (!$foundInHu && !empty($itemNameEnNorm)) {
                $foundInEn = preg_match('/\b' . preg_quote($itemNameEnNorm, '/') . '\b/u', $normalizedLine);
            }

            if ($foundInHu || $foundInEn) {
                Log::debug("[ClothingExtractor][processLineItem] Matched item '{$subCategory->name}' (slug: {$subCategory->slug}) in line.");

                $foundItemDetails = [ /* ... create item details ... */
                    'item' => $subCategory->name, 'item_en' => $subCategory->name_en,
                    'category' => $subCategory->slug, 'category_name' => $subCategory->name,
                    'is_recommended' => true,
                    'color' => null, 'color_en' => null, 'style' => null, 'style_en' => null,
                    'material' => null, 'material_en' => null, 'fit' => null, 'fit_en' => null,
                    'pattern' => null, 'pattern_en' => null, 'detail' => null, 'detail_en' => null,
                    'season' => null, 'season_en' => null, 'brand' => null, 'brand_en' => null,
                ];

                Log::debug("[ClothingExtractor][processLineItem] Finding tags for '{$subCategory->name}' in line: " . $normalizedLine);
                $foundTagsInfo = $this->findTagsInContext($normalizedLine);
                Log::debug("[ClothingExtractor][processLineItem] Tags found for '{$subCategory->name}':", ['tags' => $foundTagsInfo]);

                foreach ($foundTagsInfo as $tagInfo) {
                    $tag = $tagInfo['tag']; $tagType = $tag->type;
                    $logMsg = "Assigning tag '{$tag->name}' (Type: {$tagType}) to item '{$foundItemDetails['item']}'";
                    if ($foundItemDetails[$tagType] !== null) { $logMsg .= " (Overwriting previous value: {$foundItemDetails[$tagType]})"; }
                    Log::debug("[ClothingExtractor][processLineItem] " . $logMsg);

                    if (array_key_exists($tagType, $foundItemDetails)) {
                        $foundItemDetails[$tagType] = $tag->name;
                        if (array_key_exists($tagType . '_en', $foundItemDetails)) { $foundItemDetails[$tagType . '_en'] = $tag->name_en; }
                    }
                    if ($tagType === 'brand') {
                        $foundItemDetails['brand'] = $tag->name; $foundItemDetails['brand_en'] = $tag->name_en;
                        Log::debug("[ClothingExtractor][processLineItem] Specifically assigned BRAND '{$tag->name}' to item '{$foundItemDetails['item']}'.");
                    }
                }

                Log::debug("[ClothingExtractor][processLineItem] Final attributes for '{$foundItemDetails['item']}' from this line:", ['details' => $foundItemDetails]);
                $results[] = $foundItemDetails;
                $foundItemForThisLine = true;


            }
        }
        if (!$foundItemForThisLine) {
            Log::debug("[ClothingExtractor][processLineItem] No item matched in line: '{$normalizedLine}'");
        }
    }

    /**
     * @param array $results
     * @return array
     */
    private function mergeDuplicateItems(array $results): array
    {
        $merged = [];
        Log::debug("[ClothingExtractor][Merge] Starting merge process.", ['input_count' => count($results)]);
        foreach ($results as $newItem) {
            $key = $newItem['item'];
            $merged[$key] = $newItem;
        }
        Log::debug("[ClothingExtractor][Merge] Finished merge (last mention wins).", ['output_count' => count($merged)]);
        return array_values($merged);
    }

    /**
     * @param string $normalizedContext
     * @return array
     */
    private function findTagsInContext(string $normalizedContext): array
    {
        $foundTagsInfo = [];
        $foundTagIds = [];

        if (empty(trim($normalizedContext))) { return []; }

        foreach ($this->tags as $tag) {
            $tagType = $tag->type; $tagNameHu = $tag->name; $tagNameEn = $tag->name_en;
            $tagNameHuNorm = $this->normalizeText($tagNameHu); $tagNameEnNorm = !empty($tagNameEn) ? $this->normalizeText($tagNameEn) : '';
            $tagFoundInContext = false;

            if ((empty($tagNameHuNorm) || mb_strlen($tagNameHuNorm) < 2) && (empty($tagNameEnNorm) || mb_strlen($tagNameEnNorm) < 2)) { continue; }

            $foundMatch = false;

            if ($tag->slug === 'oversized') {
                Log::debug("[findTagsInContext Debug] Checking for 'oversized' in: '{$normalizedContext}'");
                $matchResult = preg_match('/\b' . preg_quote($tagNameHuNorm, '/') . '\b/u', $normalizedContext);
                Log::debug("[findTagsInContext Debug] preg_match result for oversized (hu: '{$tagNameHuNorm}'): " . ($matchResult ? 'true' : 'false'));
                if (!$matchResult && !empty($tagNameEnNorm)) {
                    $matchResultEn = preg_match('/\b' . preg_quote($tagNameEnNorm, '/') . '\b/u', $normalizedContext);
                    Log::debug("[findTagsInContext Debug] preg_match result for oversized (en: '{$tagNameEnNorm}'): " . ($matchResultEn ? 'true' : 'false'));
                }
            }

            if ($tagType === 'brand') {
                Log::debug("[findTagsInContext Debug][Brand] Checking for brand '{$tagNameHu}' / '{$tagNameEn}' (slug: {$tag->slug})");
                if ($tag->relationLoaded('synonyms') && $tag->synonyms->isNotEmpty()) {
                    Log::debug("[findTagsInContext Debug][Brand] Synonyms:", ['synonyms' => $tag->synonyms->pluck('synonym', 'language')->toArray()]);
                }
            }

            if (!$foundMatch && $tagType === 'color' && !empty($tagNameHuNorm)) {
                foreach ($this->prefixesHu as $prefix) { /* ... prefix logic ... */
                    $prefixHuNorm = $this->normalizeText($prefix->prefix); if (empty($prefixHuNorm)) continue;
                    $combinedNorm = $prefixHuNorm . ' ' . $tagNameHuNorm;
                    if (preg_match('/\b' . preg_quote($combinedNorm, '/') . '\b/u', $normalizedContext)) {
                        if (!in_array($tag->id, $foundTagIds)) {
                            $foundTagsInfo[] = ['tag' => $tag, 'prefix' => $prefix->prefix]; $foundTagIds[] = $tag->id;
                            $foundMatch = true; Log::debug("[findTagsInContext] Found '{$tag->name}' (with prefix '{$prefix->prefix}')"); break; } } }
                if ($foundMatch) continue;
            }

            if (!$foundMatch && !empty($tagNameHuNorm)) {
                if (preg_match('/\b' . preg_quote($tagNameHuNorm, '/') . '\b/u', $normalizedContext)) {
                    if (!in_array($tag->id, $foundTagIds)) {
                        $foundTagsInfo[] = ['tag' => $tag, 'prefix' => null]; $foundTagIds[] = $tag->id;
                        $foundMatch = true; Log::debug("[findTagsInContext] Found '{$tag->name}' (HU)"); } } }
            if (!$foundMatch && !empty($tagNameEnNorm)) {
                if (preg_match('/\b' . preg_quote($tagNameEnNorm, '/') . '\b/u', $normalizedContext)) {
                    if (!in_array($tag->id, $foundTagIds)) {
                        $foundTagsInfo[] = ['tag' => $tag, 'prefix' => null]; $foundTagIds[] = $tag->id;
                        $foundMatch = true; Log::debug("[findTagsInContext] Found '{$tag->name_en}' (EN)"); } } }

            if (!$foundMatch && $tag->relationLoaded('synonyms') && $tag->synonyms->isNotEmpty()) {
                foreach ($tag->synonyms as $synonym) {
                    $synonymNorm = $this->normalizeText($synonym->synonym);
                    if (!empty($synonymNorm) && mb_strlen($synonymNorm) >= 2) {
                        if (preg_match('/\b' . preg_quote($synonymNorm, '/') . '\b/u', $normalizedContext)) {
                            if (!in_array($tag->id, $foundTagIds)) {
                                $foundTagsInfo[] = ['tag' => $tag, 'prefix' => null]; $foundTagIds[] = $tag->id;
                                $foundMatch = true; Log::debug("[findTagsInContext] Found '{$tag->name}' via Synonym '{$synonym->synonym}'");
                                if ($tagType === 'brand') {
                                    Log::debug("[findTagsInContext Debug][Brand] Matched brand '{$tag->name}' via Synonym '{$synonym->synonym}' in context: '{$normalizedContext}'");
                                }
                                break; } } } } }

        }
        return $foundTagsInfo;
    }

}
