<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\Tag;

class TagSynonymSeeder extends Seeder
{
    /**
     * Helper function to get tag ID by slug. Caching results.
     */
    private function getTagIdBySlug(string $slug, array &$slugToIdMap): ?int
    {
        if (array_key_exists($slug, $slugToIdMap)) {
            return $slugToIdMap[$slug];
        }

        $tag = Tag::where('slug', $slug)->select('id')->first();
        $id = $tag?->id;

        $slugToIdMap[$slug] = $id;

        if ($id === null) {
            Log::warning("TagSynonymSeeder Helper: Tag not found for slug '{$slug}'.");
        }

        return $id;
    }

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('Starting TagSynonymSeeder...');

        DB::table('tag_synonyms')->truncate();
        $this->command->info('Tag synonyms table truncated.');

        $slugToIdMap = [];

        $rawData = [
            ['slug' => 'black', 'synonym' => 'koromfekete', 'language' => 'hu'],
            ['slug' => 'black', 'synonym' => 'éjfekete', 'language' => 'hu'],
            ['slug' => 'black', 'synonym' => 'coal black', 'language' => 'en'],
            ['slug' => 'white', 'synonym' => 'hófehér', 'language' => 'hu'],
            ['slug' => 'white', 'synonym' => 'snow white', 'language' => 'en'],
            ['slug' => 'gray', 'synonym' => 'hamuszürke', 'language' => 'hu'],
            ['slug' => 'gray', 'synonym' => 'grey', 'language' => 'en'],
            ['slug' => 'navy', 'synonym' => 'sötétkék', 'language' => 'hu'],
            ['slug' => 'navy', 'synonym' => 'navy blue', 'language' => 'en'],
            ['slug' => 'light-blue', 'synonym' => 'világoskék', 'language' => 'hu'],
            ['slug' => 'burgundy', 'synonym' => 'bordó', 'language' => 'hu'],
            ['slug' => 'burgundy', 'synonym' => 'maroon', 'language' => 'en'],
            ['slug' => 'cream', 'synonym' => 'törtfehér', 'language' => 'hu'],
            ['slug' => 'cream', 'synonym' => 'off-white', 'language' => 'en'],
            ['slug' => 'tan', 'synonym' => 'cserszínű', 'language' => 'hu'],
            ['slug' => 'slim-fit', 'synonym' => 'szűk', 'language' => 'hu'],
            ['slug' => 'fitted', 'synonym' => 'testhezálló', 'language' => 'hu'],
            ['slug' => 'skinny-fit', 'synonym' => 'nagyon szűk', 'language' => 'hu'],
            ['slug' => 'skinny-fit', 'synonym' => 'skinny', 'language' => 'en'],
            ['slug' => 'loose-fit', 'synonym' => 'bő', 'language' => 'hu'],
            ['slug' => 'loose-fit', 'synonym' => 'laza', 'language' => 'hu'],
            ['slug' => 'loose-fit', 'synonym' => 'loose', 'language' => 'en'],
            ['slug' => 'regular-fit', 'synonym' => 'szabványos', 'language' => 'hu'],
            ['slug' => 'regular-fit', 'synonym' => 'normál', 'language' => 'hu'],
            ['slug' => 'straight-fit', 'synonym' => 'egyenes szabású', 'language' => 'hu'],
            ['slug' => 'straight-fit', 'synonym' => 'straight leg', 'language' => 'en'],
            ['slug' => 'high-waist', 'synonym' => 'magas derék', 'language' => 'hu'],
            ['slug' => 'high-waist', 'synonym' => 'magas derekú', 'language' => 'hu'],
            ['slug' => 'casual', 'synonym' => 'hétköznapi', 'language' => 'hu'],
            ['slug' => 'casual', 'synonym' => 'everyday', 'language' => 'en'],
            ['slug' => 'elegant', 'synonym' => 'elegáns', 'language' => 'hu'],
            ['slug' => 'elegant', 'synonym' => 'smart', 'language' => 'en'],
            ['slug' => 'denim', 'synonym' => 'farmer', 'language' => 'hu'],
            ['slug' => 'denim', 'synonym' => 'farmerkék', 'language' => 'hu'],
            ['slug' => 'faux-leather', 'synonym' => 'műbőr', 'language' => 'hu'],
            ['slug' => 'faux-leather', 'synonym' => 'bőrhatású', 'language' => 'hu'],
            ['slug' => 'lightweight', 'synonym' => 'vékony', 'language' => 'hu'],
            ['slug' => 'lightweight', 'synonym' => 'könnyű', 'language' => 'hu'],
            ['slug' => 'heavyweight', 'synonym' => 'vastag', 'language' => 'hu'],
            ['slug' => 'heavyweight', 'synonym' => 'nehéz', 'language' => 'hu'],
            ['slug' => 'high-neck', 'synonym' => 'magas nyakú', 'language' => 'hu'],
            ['slug' => 'high-neck', 'synonym' => 'garbó', 'language' => 'hu'],
            ['slug' => 'crew-neck', 'synonym' => 'kerek nyakú', 'language' => 'hu'],
            ['slug' => 'button-up', 'synonym' => 'gombos', 'language' => 'hu'],
            ['slug' => 'zip-up', 'synonym' => 'cipzáras', 'language' => 'hu'],
            ['slug' => 'ripped', 'synonym' => 'szakadt', 'language' => 'hu'],
            ['slug' => 'ripped', 'synonym' => 'szaggatott', 'language' => 'hu'],
            ['slug' => 'washed', 'synonym' => 'koptatott', 'language' => 'hu'],
            ['slug' => 'washed', 'synonym' => 'fakított', 'language' => 'hu'],
            ['slug' => 'hugo-boss', 'synonym' => 'Boss', 'language' => 'en'],

            ['slug' => 't-shirt', 'synonym' => 'tee', 'language' => 'en'],
            ['slug' => 'high-waist', 'synonym' => 'high-waisted', 'language' => 'en'],
            ['slug' => 'relaxed-fit', 'synonym' => 'laza', 'language' => 'hu'],
            ['slug' => 'wide-leg', 'synonym' => 'bő szárú', 'language' => 'hu'],
            ['slug' => 'wide-leg', 'synonym' => 'wide leg', 'language' => 'en'],
            ['slug' => 'oatmeal', 'synonym' => 'zabpehely színű', 'language' => 'hu'],
            ['slug' => 'oatmeal', 'synonym' => 'törtfehér', 'language' => 'hu'],
            ['slug' => 'taupe', 'synonym' => 'szürkésbarna', 'language' => 'hu'],
            ['slug' => 'suede', 'synonym' => 'velúr', 'language' => 'hu'],
            ['slug' => 'suede', 'synonym' => 'hasított bőr', 'language' => 'hu'],
            ['slug' => 'silk-blend', 'synonym' => 'selyem keverék', 'language' => 'hu'],
            ['slug' => 'silk-blend', 'synonym' => 'silk blend', 'language' => 'en'],
            ['slug' => 'emerald-green', 'synonym' => 'smaragdzöld', 'language' => 'hu'],
            ['slug' => 'emerald-green', 'synonym' => 'emerald', 'language' => 'en'],
            ['slug' => 'breathable', 'synonym' => 'légáteresztő', 'language' => 'hu'],
            ['slug' => 'breathable', 'synonym' => 'jól szellőző', 'language' => 'hu'],
            ['slug' => 'sleek', 'synonym' => 'sima', 'language' => 'hu'],
            ['slug' => 'sleek', 'synonym' => 'letisztult', 'language' => 'hu'],
            ['slug' => 'autumn', 'synonym' => 'fall', 'language' => 'en'],
            ['slug' => 'joggers', 'synonym' => 'melegítőalsó', 'language' => 'hu'],
            ['slug' => 'joggers', 'synonym' => 'sweatpants', 'language' => 'en'],
            ['slug' => 'sweater', 'synonym' => 'pulcsi', 'language' => 'hu'],
            ['slug' => 'sweater', 'synonym' => 'jumper', 'language' => 'en'],
            ['slug' => 'hoodie', 'synonym' => 'kapucnis pulcsi', 'language' => 'hu'],
            ['slug' => 'sneaker', 'synonym' => 'edzőcipő', 'language' => 'hu'],
            ['slug' => 'sneaker', 'synonym' => 'sportcipő', 'language' => 'hu'],
            ['slug' => 'sneaker', 'synonym' => 'tornacipő', 'language' => 'hu'],
            ['slug' => 'sneaker', 'synonym' => 'trainers', 'language' => 'en'],
            ['slug' => 'trousers', 'synonym' => 'pants', 'language' => 'en'],
            ['slug' => 'water-repellent', 'synonym' => 'vízlepergető', 'language' => 'hu'],
            ['slug' => 'waterproof', 'synonym' => 'vízálló', 'language' => 'hu'],
            ['slug' => 'camouflage', 'synonym' => 'terepmintás', 'language' => 'hu'],
            ['slug' => 'camouflage', 'synonym' => 'camo', 'language' => 'en'],
            ['slug' => 'tartan', 'synonym' => 'skótkockás', 'language' => 'hu'],
            ['slug' => 'tartan', 'synonym' => 'plaid', 'language' => 'en'],
            ['slug' => 'houndstooth', 'synonym' => 'tyúkláb mintás', 'language' => 'hu'],
            ['slug' => 'graphic-print', 'synonym' => 'grafikus', 'language' => 'hu'],
            ['slug' => 'logo-print', 'synonym' => 'logós', 'language' => 'hu'],
            ['slug' => 'text-print', 'synonym' => 'szöveges', 'language' => 'hu'],
            ['slug' => 'tie-dye', 'synonym' => 'batikolt', 'language' => 'hu'],
            ['slug' => 'viscose', 'synonym' => 'rayon', 'language' => 'en'],
            ['slug' => 'spandex', 'synonym' => 'elasztán', 'language' => 'hu'],
            ['slug' => 'spandex', 'synonym' => 'elastane', 'language' => 'en'],
            ['slug' => 'heavy-knit', 'synonym' => 'vastag kötött', 'language' => 'hu'],
            ['slug' => 'heavy-knit', 'synonym' => 'chunky knit', 'language' => 'en'],
            ['slug' => 'button-up', 'synonym' => 'button-down', 'language' => 'en'],
        ];

        $synonymsToInsert = [];
        $notFoundSlugs = [];
        $addedSynonyms = [];

        $this->command->line('Fetching all tag slugs for synonym mapping...');
        $allTagSlugs = Tag::pluck('id', 'slug')->all();
        $this->command->info('Tag slugs fetched.');

        foreach ($rawData as $data) {
            if (empty($data['slug']) || empty($data['synonym']) || empty($data['language'])) {
                Log::warning("TagSynonymSeeder: Skipping raw data entry due to missing slug, synonym, or language.", $data);
                continue;
            }

            $tagId = $allTagSlugs[$data['slug']] ?? null;

            if ($tagId !== null) {
                $synonymKey = $data['synonym'] . '_' . $data['language'];
                if (!isset($addedSynonyms[$synonymKey])) {
                    $synonymsToInsert[] = [
                        'tag_id' => $tagId,
                        'synonym' => $data['synonym'],
                        'language' => $data['language'],
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                    $addedSynonyms[$synonymKey] = true;
                } else {
                    // Log::warning("TagSynonymSeeder: Duplicate synonym+language definition skipped in seeder raw data array.", ['synonym' => $data['synonym'], 'language' => $data['language']]);
                }
            } else {
                $notFoundSlugs[$data['slug']] = true;
            }
        }

        if (!empty($notFoundSlugs)) {
            $missingSlugs = implode(', ', array_keys($notFoundSlugs));
            Log::warning("TagSynonymSeeder: Could not find tags for the following slugs: " . $missingSlugs);
            $this->command->warn("TagSynonymSeeder: Could not find tags for the following slugs: " . $missingSlugs);
        }

        $this->command->line('Inserting ' . count($synonymsToInsert) . ' unique tag synonyms...');
        $insertedCount = 0;
        $errorCount = 0;

        foreach (array_chunk($synonymsToInsert, 100) as $chunk) {
            try {
                DB::table('tag_synonyms')->insert($chunk);
                $insertedCount += count($chunk);
            } catch (\Illuminate\Database\QueryException $e) {
                Log::error("TagSynonymSeeder: Error inserting chunk of synonyms.", ['error' => $e->getMessage(), 'chunk_sample' => $chunk[0] ?? null]);
                $errorCount += count($chunk);
            }
        }


        if ($errorCount > 0) {
            $this->command->error("Tag synonyms seeding partially failed. Inserted: {$insertedCount}, Errors: {$errorCount}. Check logs for details.");
        } else {
            $this->command->info("Tag synonyms seeded successfully ({$insertedCount} entries).");
        }
        $this->command->info('TagSynonymSeeder finished.');
    }
}
