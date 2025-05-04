<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Partner;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ProductSeeder extends Seeder
{
    private array $partnerMap = [];
    private array $categoryMap = [];
    private array $tagMap = [];

    /** Prepare lookup maps */
    private function prepareLookupData(): void
    {
        $this->command?->line("Preparing lookup data for ProductSeeder...");
        $this->partnerMap = Partner::pluck('id', 'name')->mapWithKeys(fn ($id, $name) => [strtolower($name) => $id])->toArray();
        $this->categoryMap = Category::pluck('id', 'slug')->toArray();
        $this->tagMap = Tag::pluck('id', 'slug')->toArray();
        $this->command?->info("Lookup data prepared.");
    }

    /** Get partner ID */
    private function getPartnerId(string $name): ?int
    {
        return $this->partnerMap[strtolower($name)] ?? null;
    }

    /** Get category ID */
    private function getCategoryId(?string $slug): ?int
    {
        if (empty($slug)) return null;
        return $this->categoryMap[$slug] ?? null;
    }

    /** Get tag ID */
    private function getTagId(?string $slug): ?int
    {
        if (empty($slug)) return null;
        return $this->tagMap[$slug] ?? null;
    }

    /** Map gender */
    private function mapGender(?string $genderString): string
    {
        if ($genderString === null) return 'unisex';
        $lowerGender = strtolower($genderString);
        if (str_contains($lowerGender, 'ferfi') || str_contains($lowerGender, 'férfi') || str_contains($lowerGender, 'man') || str_contains($lowerGender, 'male')) return 'male';
        if (str_contains($lowerGender, 'női') || str_contains($lowerGender, 'woman') || str_contains($lowerGender, 'female')) return 'female';
        return 'unisex';
    }

    /**
     * @return void
     */
    public function run(): void
    {
        $this->prepareLookupData();

        $scrapedDataFile = storage_path('app/scraped_products_output.php');

        if (!file_exists($scrapedDataFile)) {
            $this->command?->error("Scraped data file not found at: {$scrapedDataFile}");
            $this->command?->warn("Please run the 'app:scrape-products' command first and ensure the output file exists.");
            return;
        }

        try {
            ob_start();
            require $scrapedDataFile;
            ob_end_clean();

            if (!is_array($productsData)) {
                throw new \Exception('$productsData variable defined in the file is not an array.');
            }
            $this->command?->info("Successfully loaded data from: {$scrapedDataFile}");

        } catch (\Throwable $e) {
            $this->command?->error("Failed to load or parse scraped data file: {$scrapedDataFile}");
            $this->command?->error("Error: " . $e->getMessage());
            Log::error("ProductSeeder: Failed to load scraped data", ['file' => $scrapedDataFile, 'error' => $e->getMessage()]);
            return;
        }

        $this->command?->line("Deleting existing products and product_tags entries...");
        DB::table('product_tags')->delete();
        Product::query()->delete();
        $this->command?->info("Existing products deleted.");

        $this->command?->line("Starting product insertion from loaded data...");
        $createdCount = 0;
        $skippedCount = 0;
        $totalToProcess = count($productsData);

        foreach ($productsData as $index => $data) {
            if (($index + 1) % 100 == 0) {
                $this->command?->line("Processing product " . ($index + 1) . " / {$totalToProcess}...");
            }

            if (empty($data['name']) || empty($data['partner_name']) || empty($data['category_slug'])) {
                Log::warning("ProductSeeder: Skipping product due to missing essential data.", ['index' => $index, 'data' => $data]);
                $this->command?->warn("Skipping product #".($index+1)." due to missing name, partner_name, or category_slug.");
                $skippedCount++;
                continue;
            }

            $partnerId = $this->getPartnerId($data['partner_name']);
            $categoryId = $this->getCategoryId($data['category_slug']);

            if (!$partnerId) {
                Log::warning("ProductSeeder: Skipping product - Partner ID not found.", ['partner_name' => $data['partner_name'], 'product_name' => $data['name']]);
                $this->command?->warn("Skipping '{$data['name']}' - Partner '{$data['partner_name']}' not found in DB.");
                $skippedCount++;
                continue;
            }
            if (!$categoryId) {
                Log::warning("ProductSeeder: Skipping product - Category ID not found.", ['category_slug' => $data['category_slug'], 'product_name' => $data['name']]);
                $this->command?->warn("Skipping '{$data['name']}' - Category slug '{$data['category_slug']}' not found in DB.");
                $skippedCount++;
                continue;
            }

            try {
                $product = Product::create([
                    'partner_id' => $partnerId,
                    'category_id' => $categoryId,
                    'name' => $data['name'],
                    'description' => $data['description'] ?? null,
                    'price' => $data['price'] ?? 0,
                    'sale_price' => $data['sale_price'] ?? null,
                    'currency' => $data['currency'] ?? 'HUF',
                    'product_url' => $data['product_url'] ?? '',
                    'affiliate_url' => $data['affiliate_url'] ?? $data['product_url'] ?? '',
                    'image_url' => $data['image_url'] ?? '',
                    'gender' => $this->mapGender($data['gender_string'] ?? null),
                    'available' => $data['available'] ?? true,
                ]);

                $tagIdsToSync = [];
                $defaultRelevance = 1.00;

                if (!empty($data['brand_slug'])) {
                    $brandTagId = $this->getTagId($data['brand_slug']);
                    if ($brandTagId) {
                        $tagIdsToSync[$brandTagId] = ['relevance_score' => $defaultRelevance];
                    } else { Log::warning("ProductSeeder: Brand Tag not found: '{$data['brand_slug']}' for product #{$product->id}"); }
                }

                if (!empty($data['tag_slugs']) && is_array($data['tag_slugs'])) {
                    foreach ($data['tag_slugs'] as $tagSlug) {
                        if(empty($tagSlug)) continue;
                        $tagId = $this->getTagId($tagSlug);
                        if ($tagId && !isset($tagIdsToSync[$tagId])) {
                            $tagIdsToSync[$tagId] = ['relevance_score' => $defaultRelevance];
                        } elseif (!$tagId) {
                            Log::warning("ProductSeeder: Tag not found: '{$tagSlug}' for product #{$product->id}");
                        }
                    }
                }

                if (!empty($tagIdsToSync)) {
                    $product->tags()->sync($tagIdsToSync);
                }

                $createdCount++;

            } catch (\Exception $e) {
                Log::error("ProductSeeder: Failed to create product or attach tags.", ['product_name' => $data['name'] ?? 'N/A', 'error' => $e->getMessage()]);
                $this->command?->error("Error processing product '{$data['name']}': " . $e->getMessage());
                $skippedCount++;
            }

        }

        $this->command?->info("Product seeding finished from file. Created: {$createdCount}, Skipped: {$skippedCount}.");

    }
}
