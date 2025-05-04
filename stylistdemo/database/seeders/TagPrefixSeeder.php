<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TagPrefix;

class TagPrefixSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        TagPrefix::truncate();

        $prefixes = [
            ['prefix' => 'sötét',      'language' => 'hu', 'prefix_en' => 'dark',      'type' => 'color'],
            ['prefix' => 'világos',    'language' => 'hu', 'prefix_en' => 'light',     'type' => 'color'],
            ['prefix' => 'közép',      'language' => 'hu', 'prefix_en' => 'medium',    'type' => 'color'],
            ['prefix' => 'mély',       'language' => 'hu', 'prefix_en' => 'deep',      'type' => 'color'],
            ['prefix' => 'halvány',    'language' => 'hu', 'prefix_en' => 'pale',      'type' => 'color'],
            ['prefix' => 'élénk',      'language' => 'hu', 'prefix_en' => 'bright',    'type' => 'color'],
            ['prefix' => 'pasztell',   'language' => 'hu', 'prefix_en' => 'pastel',    'type' => 'color'],
            ['prefix' => 'neon',       'language' => 'hu', 'prefix_en' => 'neon',      'type' => 'color'],
            ['prefix' => 'király',     'language' => 'hu', 'prefix_en' => 'royal',     'type' => 'color'],
            ['prefix' => 'ég',         'language' => 'hu', 'prefix_en' => 'sky',       'type' => 'color'],
            ['prefix' => 'tenger',     'language' => 'hu', 'prefix_en' => 'sea',       'type' => 'color'],
            ['prefix' => 'babér',      'language' => 'hu', 'prefix_en' => 'laurel',    'type' => 'color'],
            ['prefix' => 'fű',         'language' => 'hu', 'prefix_en' => 'grass',     'type' => 'color'],
            ['prefix' => 'olaj',       'language' => 'hu', 'prefix_en' => 'oil',       'type' => 'color'],
            ['prefix' => 'mustár',     'language' => 'hu', 'prefix_en' => 'mustard',   'type' => 'color'],
            ['prefix' => 'rozsda',     'language' => 'hu', 'prefix_en' => 'rust',      'type' => 'color'],
            ['prefix' => 'hamu',       'language' => 'hu', 'prefix_en' => 'ash',       'type' => 'color'],
            ['prefix' => 'ezüst',      'language' => 'hu', 'prefix_en' => 'silver',    'type' => 'color'],
            ['prefix' => 'arany',      'language' => 'hu', 'prefix_en' => 'gold',      'type' => 'color'],
            ['prefix' => 'korom',      'language' => 'hu', 'prefix_en' => 'soot',      'type' => 'color'],
            ['prefix' => 'szén',       'language' => 'hu', 'prefix_en' => 'charcoal',  'type' => 'color'],
            ['prefix' => 'hó',         'language' => 'hu', 'prefix_en' => 'snow',      'type' => 'color'],
            ['prefix' => 'tört',       'language' => 'hu', 'prefix_en' => 'off',       'type' => 'color'],
            ['prefix' => 'tégla',      'language' => 'hu', 'prefix_en' => 'brick',     'type' => 'color'],
            ['prefix' => 'vér',        'language' => 'hu', 'prefix_en' => 'blood',     'type' => 'color'],
            ['prefix' => 'barack',     'language' => 'hu', 'prefix_en' => 'peach',     'type' => 'color'],
            ['prefix' => 'málna',      'language' => 'hu', 'prefix_en' => 'raspberry', 'type' => 'color'],
            ['prefix' => 'padlizsán',  'language' => 'hu', 'prefix_en' => 'eggplant',  'type' => 'color'],
            ['prefix' => 'homok',      'language' => 'hu', 'prefix_en' => 'sand',      'type' => 'color'],
            ['prefix' => 'galamb',     'language' => 'hu', 'prefix_en' => 'dove',      'type' => 'color'],

            // --- Hungarian intensity prefixes (type: intensity) --- NEW
            ['prefix' => 'enyhén',     'language' => 'hu', 'prefix_en' => 'slightly',  'type' => 'intensity'],
            ['prefix' => 'nagyon',     'language' => 'hu', 'prefix_en' => 'very',      'type' => 'intensity'],
            ['prefix' => 'kissé',      'language' => 'hu', 'prefix_en' => 'slightly',  'type' => 'intensity'],
            ['prefix' => 'rendkívül',  'language' => 'hu', 'prefix_en' => 'extremely', 'type' => 'intensity'],
        ];

        foreach ($prefixes as $prefixData) {
            TagPrefix::create($prefixData);
        }

        $this->command->info('Tag prefixes seeded successfully (' . count($prefixes) . ' entries).');
    }
}
