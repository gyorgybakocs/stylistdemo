<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\Tag;

class TagSynonymSeeder extends Seeder
{
    /**
     * Helper function to get tag ID by slug.
     * Caching results for performance within the seeder run.
     *
     * @param string $slug
     * @param array $slugToIdMap Reference to the cache map
     * @return int|null
     */
    private function getTagIdBySlug(string $slug, array &$slugToIdMap): ?int
    {
        if (array_key_exists($slug, $slugToIdMap)) {
            return $slugToIdMap[$slug];
        }
        $tag = Tag::where('slug', $slug)->select('id')->first();
        $id = $tag?->id;
        $slugToIdMap[$slug] = $id;
        return $id;
    }

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('tag_synonyms')->truncate();

        $synonymsData = [];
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
        ];

        $synonymsToInsert = [];
        $notFoundSlugs = [];
        $addedSynonyms = [];

        foreach ($rawData as $data) {
            $tagId = $this->getTagIdBySlug($data['slug'], $slugToIdMap);

            if ($tagId !== null) {
                $synonymKey = $data['synonym'] . '_' . $data['language'] . '_' . $tagId;
                if (!isset($addedSynonyms[$synonymKey])) {
                    $synonymsToInsert[] = [
                        'tag_id' => $tagId,
                        'synonym' => $data['synonym'],
                        'language' => $data['language'] ?? 'hu',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                    $addedSynonyms[$synonymKey] = true;
                } else {
                    Log::warning("TagSynonymSeeder: Duplicate synonym definition skipped in seeder data.", ['synonym' => $data['synonym'], 'language' => $data['language'], 'tag_id' => $tagId]);
                    $this->command->warn("TagSynonymSeeder: Duplicate synonym '{$data['synonym']}' ('{$data['language']}') found for tag ID '{$tagId}' - Skipping duplicate definition.");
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

        foreach (array_chunk($synonymsToInsert, 200) as $chunk) {
            DB::table('tag_synonyms')->insert($chunk);
        }

        $this->command->info('Tag synonyms seeded successfully (' . count($synonymsToInsert) . ' entries).');
    }
}
