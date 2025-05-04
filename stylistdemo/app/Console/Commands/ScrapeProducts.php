<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Symfony\Component\DomCrawler\Crawler;
use App\Models\Category;
use App\Models\Tag;
use App\Models\Partner;
use App\Models\TagPrefix;
use Illuminate\Support\Str;

class ScrapeProducts extends Command
{
    /**
     * @var string
     */
    protected $signature = 'app:scrape-products';

    /**
     * @var string
     */
    protected $description = 'Scrapes product data (AboutYou, Zalando) and attempts to auto-fill category, brand, and tags for seeder output.';

    private array $categoryNameMap = [];
    private array $brandMap = [];
    private array $tagMap = [];
    private array $allTagSlugs = [];
    private Collection $prefixesHu;

    /**
     * @return void
     */
    private function prepareLookupData(): void
    {
        $this->line("Preparing lookup data (Categories, Tags, Brands, Prefixes)...");

        Category::select(['id', 'name', 'name_en', 'slug'])->get()->each(function ($category) {
            $slug = $category->slug;
            if ($slug) {
                $this->categoryNameMap[$this->normalizeText($category->name)] = $slug;
                if ($category->name_en && $category->name_en !== $category->name) {
                    $this->categoryNameMap[$this->normalizeText($category->name_en)] = $slug;
                }
                $this->categoryNameMap[$slug] = $slug;
            }
        });

        Tag::where('type', 'brand')->with('synonyms')->get()->each(function ($tag) {
            $slug = $tag->slug;
            if ($slug) {
                $this->brandMap[$this->normalizeText($tag->name)] = $slug;
                $this->brandMap[$this->normalizeText($tag->name_en)] = $slug;
                foreach ($tag->synonyms as $synonym) {
                    $this->brandMap[$this->normalizeText($synonym->synonym)] = $slug;
                }
                $this->brandMap[$slug] = $slug;
                $this->allTagSlugs[$slug] = true;
            }
        });

        Tag::where('type', '!=', 'brand')->with('synonyms')->get()->each(function ($tag) {
            $slug = $tag->slug;
            if ($slug) {
                $this->tagMap[$this->normalizeText($tag->name)] = $slug;
                if ($tag->name_en && $tag->name_en !== $tag->name) {
                    $this->tagMap[$this->normalizeText($tag->name_en)] = $slug;
                }
                foreach ($tag->synonyms as $synonym) {
                    $this->tagMap[$this->normalizeText($synonym->synonym)] = $slug;
                }
                $this->tagMap[$slug] = $slug;
                $this->allTagSlugs[$slug] = true;
            }
        });

        $this->prefixesHu = TagPrefix::where('language', 'hu')->where('type', 'color')->get();

        $this->info("Lookup data prepared: " . count($this->categoryNameMap) . " Categories, " . count($this->brandMap) . " Brands, " . count($this->tagMap) . " Other Tags, " . $this->prefixesHu->count() . " Prefixes.");
    }

    /**
     * @param string $text
     * @return string
     */
    private function normalizeText(string $text): string
    {
        return preg_replace('/\s+/', ' ', trim(preg_replace('/[,"();:]/', '', mb_strtolower($text, 'UTF-8'))));
    }

    /**
     * @param Crawler $node
     * @return string|null
     */
    private function safeText(Crawler $node): ?string
    {
        return $node->count() > 0 ? trim($node->text(null, true)) : null;
    }

    /**
     * @param Crawler $node
     * @param string $attribute
     * @return string|null
     */
    private function safeAttr(Crawler $node, string $attribute): ?string
    {
        return $node->count() > 0 ? $node->attr($attribute) : null;
    }

    /**
     * @param string|null $priceString
     * @return float|null
     */
    private function parsePrice(?string $priceString): ?float
    {
        if ($priceString === null) return null;
        $cleaned = preg_replace('/(Ft|€|\$|USD|EUR|GBP|\s|&nbsp;|\xc2\xa0)/u', '', $priceString);
        if (str_contains($cleaned, ',')) {
            $cleaned = str_replace('.', '', $cleaned);
            $cleaned = str_replace(',', '.', $cleaned);
        } else {
            if (substr_count($cleaned, '.') === 1 && preg_match('/\.\d{1,2}$/', $cleaned)) {
            } else {
                $cleaned = str_replace('.', '', $cleaned);
            }
        }
        $cleaned = preg_replace('/[^\d.]/u', '', $cleaned);
        return is_numeric($cleaned) ? (float)$cleaned : null;
    }

    /**
     * @param array $breadcrumbParts
     * @return string|null
     */
    private function findCategorySlugFromBreadcrumb(array $breadcrumbParts): ?string
    {
        foreach (array_reverse($breadcrumbParts) as $part) {
            $normalizedPart = $this->normalizeText($part);
            if (isset($this->categoryNameMap[$normalizedPart])) {
                $this->line("    > Category found via exact/slug match: '{$normalizedPart}' -> '{$this->categoryNameMap[$normalizedPart]}'");
                return $this->categoryNameMap[$normalizedPart];
            }
        }

        foreach (array_reverse($breadcrumbParts) as $part) {
            $normalizedPart = $this->normalizeText($part);
            foreach ($this->categoryNameMap as $catNameKey => $catSlug) {
                if (!str_contains($catNameKey, ' ') && strlen($catNameKey) > 2) {
                    if (str_starts_with($normalizedPart, $catNameKey)) {
                        $this->line("    > Category found via stem match: '{$normalizedPart}' starts with '{$catNameKey}' -> '{$catSlug}'");
                        return $catSlug;
                    }
                }
            }
        }

        $this->warn("    > Category slug could not be automatically determined from breadcrumb.");
        return null;
    }

    /**
     * @param string|null $brandGuess
     * @return string|null
     */
    private function findBrandSlugFromGuess(?string $brandGuess): ?string
    {
        if (!$brandGuess) return null;
        $normalizedGuess = $this->normalizeText(str_replace(['®', '™', '(?)', '\'s'], ['', '', '', 's'], $brandGuess));

        if (isset($this->brandMap[$normalizedGuess])) {
            return $this->brandMap[$normalizedGuess];
        }

        if (str_contains($normalizedGuess, ' ')) {
            $parts = explode(' ', $normalizedGuess);
            foreach (array_reverse($parts) as $part) {
                if (isset($this->brandMap[$part])) {
                    return $this->brandMap[$part];
                }
            }
        }

        return null;
    }

    /**
     * @param string $name
     * @param array $breadcrumbParts
     * @param string|null $identifiedBrandSlug
     * @param string|null $identifiedCategorySlug
     * @return array
     */
    private function findTagSlugs(string $name, array $breadcrumbParts, ?string $identifiedBrandSlug, ?string $identifiedCategorySlug): array
    {
        $foundTagSlugs = [];
        $textToSearch = $this->normalizeText($name);
        $breadcrumbSearchText = implode(' ', array_map([$this, 'normalizeText'], $breadcrumbParts));
        $fullSearchText = $textToSearch . ' ' . $breadcrumbSearchText;
        $wordsToSearch = preg_split('/[\s\p{P}]+/u', $fullSearchText, -1, PREG_SPLIT_NO_EMPTY) ?: [];

        foreach ($this->tagMap as $tagNameOrSynonym => $tagSlug) {
            if ($tagSlug === $identifiedBrandSlug || $tagSlug === $identifiedCategorySlug) {
                continue;
            }

            $found = false;
            if (preg_match('/\b' . preg_quote($tagNameOrSynonym, '/') . '\b/u', $fullSearchText)) {
                $found = true;
            }
            elseif (!str_contains($tagNameOrSynonym, ' ') && strlen($tagNameOrSynonym) > 2) {
                foreach ($wordsToSearch as $word) {
                    if (str_starts_with($word, $tagNameOrSynonym)) {
                        $found = true;
                        break;
                    }
                }
            }

            if ($found && isset($this->allTagSlugs[$tagSlug])) {
                $foundTagSlugs[$tagSlug] = true;
            }
        }

        return array_keys($foundTagSlugs);
    }

    /**
     * @param string|null $text
     * @return string
     */
    private function mapGenderFromString(?string $text): string {
        if ($text === null) return 'unisex';
        $lower = mb_strtolower($text, 'UTF-8');
        if (preg_match('/\b(női|nő|woman|women|female|damen|femme)\b/u', $lower)) return 'female';
        if (preg_match('/\b(férfi|ffi|man|men|male|herren|homme)\b/u', $lower)) return 'male';
        return 'unisex';
    }

    /**
     * @return int
     */
    public function handle(): int
    {
        $this->prepareLookupData();

        $this->info('Starting product data scraping...');

        $productUrls = [

        ];

        $allProductsData = [];

        foreach ($productUrls as $url) {
            sleep(3);
            $this->line("Processing: " . $url);

            $productData = [
                'partner_name' => null, 'category_slug' => null, 'name' => null,
                'description' => null, 'price' => null, 'sale_price' => null,
                'currency' => 'HUF', 'product_url' => $url, 'affiliate_url' => $url,
                'image_url' => null, 'gender_string' => 'unisex',
                'available' => true, 'brand_slug' => null, 'tag_slugs' => [],
                '_source_breadcrumb_parts' => [], '_source_brand_guess' => null,
            ];

            try {
                $response = Http::timeout(60)
                    ->withHeaders([
                        'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/100.0.4896.127 Safari/537.36',
                        'Accept-Language' => 'hu-HU,hu;q=0.9,en-US;q=0.8,en;q=0.7',
                        'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,image/avif,image/webp,image/apng,*/*;q=0.8',
                        'Accept-Encoding' => 'gzip, deflate, br',
                        'Referer' => parse_url($url, PHP_URL_SCHEME) . '://' . parse_url($url, PHP_URL_HOST) . '/',
                    ])
                    ->get($url);

                if (!$response->successful()) { $this->error("  -> ERROR fetching: Status " . $response->status()); continue; }
                $html = $response->body();
                if (empty($html)) { $this->error("  -> ERROR: Empty response body."); continue; }

                $crawler = new Crawler($html, $url);

                if (str_contains($url, 'aboutyou.hu')) {
                    $productData['partner_name'] = 'About You';
                    $productData['name'] = $this->safeText($crawler->filter('[data-testid="productName"]')->first());

                    $salePriceNode = $crawler->filter('[data-testid="finalPrice"] span')->first();
                    $originalPriceNode = $crawler->filter('[data-testid="strikePrice"]')->first();
                    $salePriceText = $this->safeText($salePriceNode);
                    $originalPriceText = $this->safeText($originalPriceNode);
                    if ($originalPriceNode->count() > 0 && $originalPriceText) {
                        $productData['price'] = $this->parsePrice($originalPriceText);
                        $productData['sale_price'] = $this->parsePrice($salePriceText);
                    } else {
                        $productData['price'] = $this->parsePrice($salePriceText);
                    }
                    $this->line("    > Prices Parsed: " . ($productData['price'] ?? 'N/A') . ($productData['sale_price'] ? " (Sale: {$productData['sale_price']})" : ""));

                    $productData['image_url'] = $this->safeAttr($crawler->filter('[data-testid="productImage"] img')->first(), 'src');
                    $this->line("    > Image URL: " . ($productData['image_url'] ? 'Found' : 'Not Found'));

                    $breadcrumbs = $crawler->filter('[data-testid="Breadcrumbs"] li[data-testid="Breadcrumb"] a');
                    if ($breadcrumbs->count() > 0) {
                        $breadcrumbParts = $breadcrumbs->each(fn(Crawler $node) => trim($node->text()));
                        $productData['_source_breadcrumb_parts'] = $breadcrumbParts;
                        $this->line("    > Breadcrumb: " . implode(' > ', $breadcrumbParts));
                        $brandGuessText = $this->safeAttr($crawler->filter('img[data-testid="brandLogo"]')->first(), 'alt');
                        if (!$brandGuessText && count($breadcrumbParts) > 0) {
                            $lastCrumb = $breadcrumbParts[count($breadcrumbParts) - 1];
                            $wordsToRemove = [
                                ' skinny fit', ' regular fit', ' loose fit', ' straight fit', ' oversized', ' tapered', ' bootcut', ' flare',
                                ' farmer', ' nadrág', ' póló', ' ing', ' pulóver', ' dzseki', ' kabát',
                                ' cipő', ' bakancs', ' csizma', ' sportcipő', ' ruha', ' szoknya', ' blúz', ' top', ' leggings',
                                ' kardigán', ' mellény', ' blézer', ' széldzseki', ' bomberdzseki', ' esőkabát', ' trenchcoat',
                                ' egyberuha', ' overál', ' playsuit', ' öltöny', ' zakó', ' öltönynadrág',
                                ' szandál', ' papucs', ' flip-flop', ' magassarkú', ' mokaszin',
                                ' öv', ' táska', ' hátizsák', ' kézitáska', ' pénztárca', ' ékszer', ' óra', ' sál', ' kendő',
                                ' sapka', ' baseball sapka', ' kalap', ' kesztyű', ' napszemüveg', ' szemüveg', ' nyakkendő', ' csokornyakkendő',
                                ' alsónemű', ' boxeralsó', ' melltartó', ' sportmelltartó', ' zokni', ' harisnya',
                                ' pizsama', ' hálóing', ' köpeny', ' bikini', ' fürdőruha', ' tankini', ' fürdőnadrág', ' boardshorts',
                                ' hosszú ujjú', ' rövid ujjú', ' felsők',
                            ];
                            $brandGuessText = trim(str_ireplace($wordsToRemove, '', $lastCrumb));
                        }
                        $productData['_source_brand_guess'] = $brandGuessText;
                        $this->line("    > Brand Guess: " . ($brandGuessText ?? 'N/A'));
                    } else {
                        $this->warn("    > Breadcrumb not found.");
                    }
                }
                elseif (str_contains($url, 'zalando.hu')) {
                    $productData['partner_name'] = 'Zalando';
                    $this->warn("  -> Zalando selectors needed! Implement extraction logic here.");
                } else {
                    $this->warn("  -> Unknown domain: " . $url); continue;
                }

                if (!empty($productData['_source_breadcrumb_parts'])) {
                    $productData['gender_string'] = $this->mapGenderFromString(implode(' ', $productData['_source_breadcrumb_parts']));
                    $this->line("    > Auto Gender: " . $productData['gender_string']);
                    $productData['category_slug'] = $this->findCategorySlugFromBreadcrumb($productData['_source_breadcrumb_parts']);
                    $this->line("    > Auto Category: " . ($productData['category_slug'] ?? 'Not Found'));
                }
                $productData['brand_slug'] = $this->findBrandSlugFromGuess($productData['_source_brand_guess']);
                $this->line("    > Auto Brand: " . ($productData['brand_slug'] ?? 'Not Found'));
                $productData['tag_slugs'] = $this->findTagSlugs(
                    $productData['name'] ?? '',
                    $productData['_source_breadcrumb_parts'] ?? [],
                    $productData['brand_slug'],
                    $productData['category_slug']
                );
                $this->line("    > Auto Tags: " . (empty($productData['tag_slugs']) ? 'None Found' : implode(', ', $productData['tag_slugs'])));

                $allProductsData[] = $productData;

            } catch (\Exception $e) {
                $this->error("  -> EXCEPTION scraping {$url}: " . $e->getMessage());
                Log::error("Scraping Exception", ['url' => $url, 'error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            }
            sleep(mt_rand(1, 2));

        }

        $this->line("\n\n" . str_repeat('-', 50));
        $this->info("// --- Generated PHP Array for ProductSeeder ---");
        $this->line("// --- Review auto-filled slugs and add any missing tags! ---");
        $this->line(str_repeat('-', 50) . "\n");

        $outputCode = '$productsData = [' . "\n";
        foreach ($allProductsData as $pData) {
            $outputCode .= "    [\n";
            $outputCode .= "        // Scraped URL: " . $pData['product_url'] . "\n";
            $breadcrumbStr = !empty($pData['_source_breadcrumb_parts']) ? implode(' > ', $pData['_source_breadcrumb_parts']) : 'N/A';
            $outputCode .= "        // Scraped Breadcrumb: " . $breadcrumbStr . "\n";
            $outputCode .= "        // Scraped Brand Guess: " . ($pData['_source_brand_guess'] ?? 'N/A') . "\n";
            $outputCode .= "        'partner_name' => '" . addslashes($pData['partner_name'] ?? 'UNKNOWN') . "',\n";
            $outputCode .= "        'category_slug' => '" . ($pData['category_slug'] ?? '') . "', // AUTO (Review!)\n";
            $outputCode .= "        'name' => '" . addslashes($pData['name'] ?? 'UNKNOWN NAME') . "',\n";
            $outputCode .= "        'description' => '" . addslashes($pData['description'] ?? '') . "',\n";
            $outputCode .= "        'price' => " . ($pData['price'] ?? 0) . ",\n";
            $outputCode .= "        'sale_price' => " . ($pData['sale_price'] ? $pData['sale_price'] : 'null') . ",\n";
            $outputCode .= "        'currency' => '" . ($pData['currency'] ?? 'HUF') . "',\n";
            $outputCode .= "        'product_url' => '" . addslashes($pData['product_url'] ?? '') . "',\n";
            $outputCode .= "        'affiliate_url' => '" . addslashes($pData['affiliate_url'] ?? '') . "',\n";
            $outputCode .= "        'image_url' => '" . addslashes($pData['image_url'] ?? '') . "',\n";
            $outputCode .= "        'gender_string' => '" . ($pData['gender_string'] ?? 'unisex') . "', // AUTO (Review!)\n";
            $outputCode .= "        'available' => " . ($pData['available'] ? 'true' : 'false') . ",\n";
            $outputCode .= "        'brand_slug' => " . ($pData['brand_slug'] ? "'" . $pData['brand_slug'] . "'" : 'null') . ", // AUTO (Review!)\n";
            $outputCode .= "        'tag_slugs' => [ // AUTO (Review & Add!)\n";
            if (!empty($pData['tag_slugs'])) {
                foreach($pData['tag_slugs'] as $slug) {
                    $outputCode .= "            '" . $slug . "',\n";
                }
            } else {
                $outputCode .= "            // No tags auto-detected.\n";
            }
            $outputCode .= "        ],\n";
            $outputCode .= "    ],\n";
        }
        $outputCode .= "];\n";

        $this->line($outputCode);

        try {
            $filePath = storage_path('app/scraped_products_output.php');
            file_put_contents($filePath, "<?php\n\n// Generated on " . now() . "\n\n" . $outputCode);
            $this->info("\nGenerated code also saved to: " . $filePath);
        } catch (\Exception $e) {
            $this->error("\nFailed to save output code to file: " . $e->getMessage());
        }

        $this->info("\nScraping finished.");
        return Command::SUCCESS;
    }
}
