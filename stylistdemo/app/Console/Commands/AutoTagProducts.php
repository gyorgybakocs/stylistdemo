<?php

namespace App\Console\Commands;

use App\Models\Product;
use App\Models\Tag;
use App\Models\Category;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class AutoTagProducts extends Command
{
    /**
     * @var string
     */
    protected $signature = 'products:auto-tag {--clear-existing : Whether to remove existing tags before adding new ones}';

    /**
     * @var string
     */
    protected $description = 'Automatically assigns tags to products based on name, description, and category.';

    private array $tagLookup = [];
    private array $categoryDefaults = []; // For category-based default tags

    /**
     * @return int
     */
    public function handle(): int
    {
        $this->info('Starting automatic product tagging...');

        $clearExisting = $this->option('clear-existing');
        if ($clearExisting) {
            $this->warn('Clearing ALL existing product-tag relationships!');
            if ($this->confirm('Are you sure you want to delete all existing tags from products?')) {
                DB::table('product_tags')->truncate();
                $this->info('Existing product tags cleared.');
            } else {
                $this->info('Aborted clearing existing tags.');
                $clearExisting = false; // Don't clear if user aborted
            }
        }

        $this->info('Loading tags and synonyms...');
        $this->buildTagLookup();
        $this->prepareCategoryDefaults();
        $this->info('Tags loaded and prepared for lookup.');

        $this->info('Processing products...');
        $totalProducts = Product::count();
        $progressBar = $this->output->createProgressBar($totalProducts);
        $progressBar->start();

        $processedCount = 0;
        $chunkSize = 100;

        Product::with('category')->chunkById($chunkSize, function ($products) use ($progressBar, &$processedCount, $clearExisting) {
            foreach ($products as $product) {
                $this->tagProduct($product, $clearExisting);
                $processedCount++;
            }
            $progressBar->advance($products->count());
        });

        $progressBar->finish();
        $this->newLine();
        $this->info("Finished processing {$processedCount} products.");

        return Command::SUCCESS;
    }

    /**
     * @return void
     */
    private function buildTagLookup(): void
    {
        $tags = Tag::with('synonyms')->get();
        $this->tagLookup = [];

        foreach ($tags as $tag) {
            $type = $tag->type;
            $id = $tag->id;

            $normalizedName = $this->normalizeText($tag->name);
            if (!empty($normalizedName) && mb_strlen($normalizedName) > 1) { // Avoid short/empty keys
                $this->tagLookup[$type][$normalizedName] = $id;
            }

            $normalizedNameEn = $this->normalizeText($tag->name_en);
            if (!empty($normalizedNameEn) && $normalizedNameEn !== $normalizedName && mb_strlen($normalizedNameEn) > 1) {
                $this->tagLookup[$type][$normalizedNameEn] = $id;
            }

            foreach ($tag->synonyms as $synonym) {
                $normalizedSynonym = $this->normalizeText($synonym->synonym);
                if (!empty($normalizedSynonym) && mb_strlen($normalizedSynonym) > 1) { // Avoid short/empty keys
                    // Map synonym to the main tag's ID
                    if (!isset($this->tagLookup[$type][$normalizedSynonym])) { // Avoid overwriting if synonym conflicts with base name
                        $this->tagLookup[$type][$normalizedSynonym] = $id;
                    }
                }
            }
        }
    }

    /**
     * @return void
     */
    private function prepareCategoryDefaults(): void
    {
        $this->categoryDefaults = [
            'jeans' => $this->getTagIdFromLookup('material', 'farmer'),
            'leather-jacket' => $this->getTagIdFromLookup('material', 'bőr'),
            'denim-jacket' => $this->getTagIdFromLookup('material', 'farmer'),
        ];
        $this->categoryDefaults = array_filter($this->categoryDefaults);
        Log::debug('[AutoTagProducts] Category Defaults Prepared:', $this->categoryDefaults);
    }

    /**
     * @param string $type
     * @param string $normalizedName
     * @return int|null
     */
    private function getTagIdFromLookup(string $type, string $normalizedName): ?int
    {
        return $this->tagLookup[$type][$normalizedName] ?? null;
    }


    /**
     * @param string|null $text
     * @return string
     */
    private function normalizeText(?string $text): string // Allow null input
    {
        if ($text === null) {
            return '';
        }
        $text = trim($text);
        $text = mb_strtolower($text, 'UTF-8');
        $text = preg_replace('/[,\\"();:]/', '', $text);
        $text = \Normalizer::normalize($text, \Normalizer::FORM_D);
        $text = preg_replace('/\p{M}/u', '', $text);
        return $text;
    }

    /**
     * @param Product $product
     * @param bool $clearExisting
     * @return void
     */
    private function tagProduct(Product $product, bool $clearExisting): void
    {
        $foundTagIds = [];
        $productNameNorm = $this->normalizeText($product->name);
        $productDescNorm = $this->normalizeText($product->description);

        $categorySlug = $product->category->slug ?? null;
        if ($categorySlug && isset($this->categoryDefaults[$categorySlug])) {
            $foundTagIds[$this->categoryDefaults[$categorySlug]] = true;
        }

        $textToSearch = $productNameNorm . ' ' . $productDescNorm;
        $words = explode(' ', preg_replace('/\s+/', ' ', $textToSearch));

        $typesToSearch = ['color', 'material', 'fit', 'brand', 'style', 'detail', 'pattern', 'season'];
        foreach ($typesToSearch as $type) {
            if (isset($this->tagLookup[$type])) {
                foreach ($this->tagLookup[$type] as $tagNameNorm => $tagId) {
                    if (str_contains(' ' . $textToSearch . ' ', ' ' . $tagNameNorm . ' ')) {
                        $foundTagIds[$tagId] = true;
                    }
                }
            }
        }

        $tagIdsToSync = array_keys($foundTagIds);
        if (!empty($tagIdsToSync)) {
            if ($clearExisting) {
                $product->tags()->sync($tagIdsToSync);
            } else {
                $product->tags()->syncWithoutDetaching($tagIdsToSync);
            }
        } elseif ($clearExisting) {
            $product->tags()->detach();
        }
    }
}
