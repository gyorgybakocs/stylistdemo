<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Tag;
use Illuminate\Support\Facades\Log;

class TagSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Tag::truncate();

        $tags = [];

        $tags = array_merge($tags, [
            ['name' => 'fekete', 'name_en' => 'black', 'type' => 'color', 'slug' => 'black'],
            ['name' => 'fehér', 'name_en' => 'white', 'type' => 'color', 'slug' => 'white'],
            ['name' => 'szürke', 'name_en' => 'gray', 'type' => 'color', 'slug' => 'gray'],
            ['name' => 'antracit', 'name_en' => 'anthracite', 'type' => 'color', 'slug' => 'anthracite'],
            ['name' => 'kék', 'name_en' => 'blue', 'type' => 'color', 'slug' => 'blue'],
            ['name' => 'tengerészkék', 'name_en' => 'navy', 'type' => 'color', 'slug' => 'navy'],
            ['name' => 'égszínkék', 'name_en' => 'sky blue', 'type' => 'color', 'slug' => 'sky-blue'],
            ['name' => 'királykék', 'name_en' => 'royal blue', 'type' => 'color', 'slug' => 'royal-blue'],
            ['name' => 'világoskék', 'name_en' => 'light blue', 'type' => 'color', 'slug' => 'light-blue'],
            ['name' => 'zöld', 'name_en' => 'green', 'type' => 'color', 'slug' => 'green'],
            ['name' => 'sötétzöld', 'name_en' => 'dark green', 'type' => 'color', 'slug' => 'dark-green'],
            ['name' => 'olívazöld', 'name_en' => 'olive', 'type' => 'color', 'slug' => 'olive'],
            ['name' => 'khaki', 'name_en' => 'khaki', 'type' => 'color', 'slug' => 'khaki'],
            ['name' => 'piros', 'name_en' => 'red', 'type' => 'color', 'slug' => 'red'],
            ['name' => 'rózsaszín', 'name_en' => 'pink', 'type' => 'color', 'slug' => 'pink'],
            ['name' => 'bordó', 'name_en' => 'burgundy', 'type' => 'color', 'slug' => 'burgundy'],
            ['name' => 'korall', 'name_en' => 'coral', 'type' => 'color', 'slug' => 'coral'],
            ['name' => 'sárga', 'name_en' => 'yellow', 'type' => 'color', 'slug' => 'yellow'],
            ['name' => 'narancssárga', 'name_en' => 'orange', 'type' => 'color', 'slug' => 'orange'],
            ['name' => 'mustársárga', 'name_en' => 'mustard', 'type' => 'color', 'slug' => 'mustard'],
            ['name' => 'mélyokker', 'name_en' => 'deep ochre', 'type' => 'color', 'slug' => 'deep-ochre'],
            ['name' => 'barna', 'name_en' => 'brown', 'type' => 'color', 'slug' => 'brown'],
            ['name' => 'bézs', 'name_en' => 'beige', 'type' => 'color', 'slug' => 'beige'],
            ['name' => 'krémszínű', 'name_en' => 'cream', 'type' => 'color', 'slug' => 'cream'],
            ['name' => 'cserszínű', 'name_en' => 'tan', 'type' => 'color', 'slug' => 'tan'],
            ['name' => 'csokoládé', 'name_en' => 'chocolate', 'type' => 'color', 'slug' => 'chocolate'],
            ['name' => 'lila', 'name_en' => 'purple', 'type' => 'color', 'slug' => 'purple'],
            ['name' => 'arany', 'name_en' => 'gold', 'type' => 'color', 'slug' => 'gold'],
            ['name' => 'ezüst', 'name_en' => 'silver', 'type' => 'color', 'slug' => 'silver'],
        ]);

        $tags = array_merge($tags, [
            ['name' => 'regular', 'name_en' => 'regular fit', 'type' => 'fit', 'slug' => 'regular-fit'],
            ['name' => 'slim', 'name_en' => 'slim fit', 'type' => 'fit', 'slug' => 'slim-fit'],
            ['name' => 'skinny', 'name_en' => 'skinny fit', 'type' => 'fit', 'slug' => 'skinny-fit'],
            ['name' => 'bő', 'name_en' => 'loose fit', 'type' => 'fit', 'slug' => 'loose-fit'],
            ['name' => 'oversized', 'name_en' => 'oversized', 'type' => 'fit', 'slug' => 'oversized'],
            ['name' => 'egyenes', 'name_en' => 'straight fit', 'type' => 'fit', 'slug' => 'straight-fit'],
            ['name' => 'comfort', 'name_en' => 'comfort fit', 'type' => 'fit', 'slug' => 'comfort-fit'],
            ['name' => 'relaxed', 'name_en' => 'relaxed fit', 'type' => 'fit', 'slug' => 'relaxed-fit'],
            ['name' => 'tapered', 'name_en' => 'tapered fit', 'type' => 'fit', 'slug' => 'tapered-fit'],
            ['name' => 'bootcut', 'name_en' => 'bootcut', 'type' => 'fit', 'slug' => 'bootcut'],
            ['name' => 'magas derekú', 'name_en' => 'high waist', 'type' => 'fit', 'slug' => 'high-waist'],
            ['name' => 'szerelt', 'name_en' => 'fitted', 'type' => 'fit', 'slug' => 'fitted'],
            ['name' => 'közepes derék', 'name_en' => 'mid rise', 'type' => 'fit', 'slug' => 'mid-rise'],
        ]);

        $tags = array_merge($tags, [
            ['name' => 'alkalmi', 'name_en' => 'casual', 'type' => 'style', 'slug' => 'casual'],
            ['name' => 'elegáns', 'name_en' => 'elegant', 'type' => 'style', 'slug' => 'elegant'],
            ['name' => 'üzleti', 'name_en' => 'business formal', 'type' => 'style', 'slug' => 'business-formal'],
            ['name' => 'smart casual', 'name_en' => 'smart casual', 'type' => 'style', 'slug' => 'smart-casual'],
            ['name' => 'sportos', 'name_en' => 'sporty', 'type' => 'style', 'slug' => 'sporty'],
            ['name' => 'utcai', 'name_en' => 'streetwear', 'type' => 'style', 'slug' => 'streetwear'],
            ['name' => 'vintage', 'name_en' => 'vintage', 'type' => 'style', 'slug' => 'vintage'],
            ['name' => 'rockos', 'name_en' => 'rock', 'type' => 'style', 'slug' => 'rock'],
            ['name' => 'grunge', 'name_en' => 'grunge', 'type' => 'style', 'slug' => 'grunge'],
            ['name' => 'minimalista', 'name_en' => 'minimalist', 'type' => 'style', 'slug' => 'minimalist'],
            ['name' => 'klasszikus', 'name_en' => 'classic', 'type' => 'style', 'slug' => 'classic'],
            ['name' => 'trendi', 'name_en' => 'trendy', 'type' => 'style', 'slug' => 'trendy'],
            ['name' => 'időtlen', 'name_en' => 'timeless', 'type' => 'style', 'slug' => 'timeless'],
            ['name' => 'egyszerű', 'name_en' => 'simple', 'type' => 'style', 'slug' => 'simple'],
        ]);

        $tags = array_merge($tags, [
            ['name' => 'egyszínű', 'name_en' => 'solid color', 'type' => 'pattern', 'slug' => 'solid-color'],
            ['name' => 'csíkos', 'name_en' => 'striped', 'type' => 'pattern', 'slug' => 'striped'],
            ['name' => 'kockás', 'name_en' => 'checked', 'type' => 'pattern', 'slug' => 'checked'],
            ['name' => 'pöttyös', 'name_en' => 'dotted', 'type' => 'pattern', 'slug' => 'dotted'],
            ['name' => 'virágos', 'name_en' => 'floral', 'type' => 'pattern', 'slug' => 'floral'],
            ['name' => 'mintás', 'name_en' => 'patterned', 'type' => 'pattern', 'slug' => 'patterned'],
            ['name' => 'állatmintás', 'name_en' => 'animal print', 'type' => 'pattern', 'slug' => 'animal-print'],
        ]);

        $tags = array_merge($tags, [
            ['name' => 'pamut', 'name_en' => 'cotton', 'type' => 'material', 'slug' => 'cotton'],
            ['name' => 'farmer', 'name_en' => 'denim', 'type' => 'material', 'slug' => 'denim'],
            ['name' => 'bőr', 'name_en' => 'leather', 'type' => 'material', 'slug' => 'leather'],
            ['name' => 'műbőr', 'name_en' => 'faux leather', 'type' => 'material', 'slug' => 'faux-leather'],
            ['name' => 'gyapjú', 'name_en' => 'wool', 'type' => 'material', 'slug' => 'wool'],
            ['name' => 'merinó', 'name_en' => 'merino wool', 'type' => 'material', 'slug' => 'merino-wool'],
            ['name' => 'poliészter', 'name_en' => 'polyester', 'type' => 'material', 'slug' => 'polyester'],
            ['name' => 'len', 'name_en' => 'linen', 'type' => 'material', 'slug' => 'linen'],
            ['name' => 'lenkeverék', 'name_en' => 'linen blend', 'type' => 'material', 'slug' => 'linen-blend'],
            ['name' => 'selyem', 'name_en' => 'silk', 'type' => 'material', 'slug' => 'silk'],
            ['name' => 'szintetikus', 'name_en' => 'synthetic', 'type' => 'material', 'slug' => 'synthetic'],
            ['name' => 'vászon', 'name_en' => 'canvas', 'type' => 'material', 'slug' => 'canvas'],
            ['name' => 'tweed', 'name_en' => 'tweed', 'type' => 'material', 'slug' => 'tweed'],
            ['name' => 'textil', 'name_en' => 'textile', 'type' => 'material', 'slug' => 'textile'],
        ]);

        $tags = array_merge($tags, [
            ['name' => 'vékony', 'name_en' => 'lightweight', 'type' => 'detail', 'slug' => 'lightweight'],
            ['name' => 'vastag', 'name_en' => 'heavyweight', 'type' => 'detail', 'slug' => 'heavyweight'],
            ['name' => 'kötött', 'name_en' => 'knitted', 'type' => 'detail', 'slug' => 'knitted'],
            ['name' => 'hímzett', 'name_en' => 'embroidered', 'type' => 'detail', 'slug' => 'embroidered'],
            ['name' => 'gombos', 'name_en' => 'button-up', 'type' => 'detail', 'slug' => 'button-up'],
            ['name' => 'cipzáras', 'name_en' => 'zip-up', 'type' => 'detail', 'slug' => 'zip-up'],
            ['name' => 'kapucnis', 'name_en' => 'hooded', 'type' => 'detail', 'slug' => 'hooded'],
            ['name' => 'galléros', 'name_en' => 'collared', 'type' => 'detail', 'slug' => 'collared'],
            ['name' => 'magas nyakú', 'name_en' => 'high neck', 'type' => 'detail', 'slug' => 'high-neck'],
            ['name' => 'kereknyakú', 'name_en' => 'crew-neck', 'type' => 'detail', 'slug' => 'crew-neck'],
            ['name' => 'V-nyakú', 'name_en' => 'V-neck', 'type' => 'detail', 'slug' => 'v-neck'],
            ['name' => 'zsebes', 'name_en' => 'pocketed', 'type' => 'detail', 'slug' => 'pocketed'],
            ['name' => 'szaggatott', 'name_en' => 'ripped', 'type' => 'detail', 'slug' => 'ripped'],
            ['name' => 'koptatott', 'name_en' => 'washed', 'type' => 'detail', 'slug' => 'washed'],
            ['name' => 'fényes', 'name_en' => 'shiny', 'type' => 'detail', 'slug' => 'shiny'],
            ['name' => 'matt', 'name_en' => 'matte', 'type' => 'detail', 'slug' => 'matte'],
            ['name' => 'vízlepergető', 'name_en' => 'water-repellent', 'type' => 'detail', 'slug' => 'water-repellent'],
            ['name' => 'oxford', 'name_en' => 'oxford weave', 'type' => 'detail', 'slug' => 'oxford-weave'],
            ['name' => 'selymes', 'name_en' => 'silky', 'type' => 'detail', 'slug' => 'silky'],
            ['name' => 'strukturált', 'name_en' => 'structured', 'type' => 'detail', 'slug' => 'structured'],
            ['name' => 'vastag kötött', 'name_en' => 'heavy knit', 'type' => 'detail', 'slug' => 'heavy-knit'],
            ['name' => 'texturált', 'name_en' => 'textured', 'type' => 'detail', 'slug' => 'textured'],
        ]);

        $tags = array_merge($tags, [
            ['name' => 'nyári', 'name_en' => 'summer', 'type' => 'season', 'slug' => 'summer'],
            ['name' => 'téli', 'name_en' => 'winter', 'type' => 'season', 'slug' => 'winter'],
            ['name' => 'tavaszi', 'name_en' => 'spring', 'type' => 'season', 'slug' => 'spring'],
            ['name' => 'őszi', 'name_en' => 'autumn', 'type' => 'season', 'slug' => 'autumn'],
            ['name' => 'átmeneti', 'name_en' => 'transitional', 'type' => 'season', 'slug' => 'transitional'],
        ]);

        $tags = array_merge($tags, [
            ['name' => 'Nike', 'name_en' => 'Nike', 'type' => 'brand', 'slug' => 'nike'],
            ['name' => 'Adidas', 'name_en' => 'Adidas', 'type' => 'brand', 'slug' => 'adidas'],
            ['name' => 'Puma', 'name_en' => 'Puma', 'type' => 'brand', 'slug' => 'puma'],
            ['name' => 'Levi\'s', 'name_en' => 'Levi\'s', 'type' => 'brand', 'slug' => 'levis'],
            ['name' => 'Tommy Hilfiger', 'name_en' => 'Tommy Hilfiger', 'type' => 'brand', 'slug' => 'tommy-hilfiger'],
            ['name' => 'Calvin Klein', 'name_en' => 'Calvin Klein', 'type' => 'brand', 'slug' => 'calvin-klein'],
            ['name' => 'Zara', 'name_en' => 'Zara', 'type' => 'brand', 'slug' => 'zara'],
            ['name' => 'H&M', 'name_en' => 'H&M', 'type' => 'brand', 'slug' => 'hm'],
            ['name' => 'Gucci', 'name_en' => 'Gucci', 'type' => 'brand', 'slug' => 'gucci'],
            ['name' => 'Prada', 'name_en' => 'Prada', 'type' => 'brand', 'slug' => 'prada'],
            ['name' => 'Polo Ralph Lauren', 'name_en' => 'Polo Ralph Lauren', 'type' => 'brand', 'slug' => 'polo-ralph-lauren'],
            ['name' => 'Hugo Boss', 'name_en' => 'Hugo Boss', 'type' => 'brand', 'slug' => 'hugo-boss'],
            ['name' => 'Boss', 'name_en' => 'Boss', 'type' => 'brand', 'slug' => 'boss'],
            ['name' => 'GANT', 'name_en' => 'Gant', 'type' => 'brand', 'slug' => 'gant'],
            ['name' => 'Lacoste', 'name_en' => 'Lacoste', 'type' => 'brand', 'slug' => 'lacoste'],
            ['name' => 'Guess', 'name_en' => 'Guess', 'type' => 'brand', 'slug' => 'guess'],
            ['name' => 'Dr. Martens', 'name_en' => 'Dr. Martens', 'type' => 'brand', 'slug' => 'dr-martens'],
            ['name' => 'Timberland', 'name_en' => 'Timberland', 'type' => 'brand', 'slug' => 'timberland'],
            ['name' => 'UGG', 'name_en' => 'UGG', 'type' => 'brand', 'slug' => 'ugg'],
            ['name' => 'Clarks', 'name_en' => 'Clarks', 'type' => 'brand', 'slug' => 'clarks'],
            ['name' => 'Red Wing', 'name_en' => 'Red Wing Shoes', 'type' => 'brand', 'slug' => 'red-wing'],
            ['name' => 'Carhartt', 'name_en' => 'Carhartt WIP', 'type' => 'brand', 'slug' => 'carhartt-wip'],
            ['name' => 'Dickies', 'name_en' => 'Dickies', 'type' => 'brand', 'slug' => 'dickies'],
        ]);

        $now = now();
        $tagsWithTimestamps = array_map(function ($tag) use ($now) {
            $tag['created_at'] = $now;
            $tag['updated_at'] = $now;
            if (empty($tag['name']) || empty($tag['name_en']) || empty($tag['type']) || empty($tag['slug'])) {
                Log::error("TagSeeder: Incomplete tag definition skipped.", $tag);
                return null;
            }
            return $tag;
        }, $tags);

        $tagsWithTimestamps = array_filter($tagsWithTimestamps);

        try {
            foreach (array_chunk($tagsWithTimestamps, 200) as $chunk) {
                DB::table('tags')->insert($chunk);
            }
            $this->command->info('Tags seeded successfully (' . count($tagsWithTimestamps) . ' entries).');
        } catch (\Exception $e) {
            Log::error("TagSeeder: Error during tag insertion.", ['error' => $e->getMessage()]);
            $this->command->error('TagSeeder: Error during tag insertion. Check logs.');
        }
    }
}
