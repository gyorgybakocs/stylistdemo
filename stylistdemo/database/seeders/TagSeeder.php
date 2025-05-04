<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Tag;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class TagSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('Starting TagSeeder...');

        Schema::disableForeignKeyConstraints();
        Tag::truncate();
        Schema::enableForeignKeyConstraints();
        $this->command->info('Tags table truncated.');

        $tags = [];

        $tags['color'] = [
            ['name' => 'fekete', 'name_en' => 'black', 'slug' => 'black'],
            ['name' => 'fehér', 'name_en' => 'white', 'slug' => 'white'],
            ['name' => 'szürke', 'name_en' => 'gray', 'slug' => 'gray'],
            ['name' => 'antracit', 'name_en' => 'anthracite', 'slug' => 'anthracite'],
            ['name' => 'kék', 'name_en' => 'blue', 'slug' => 'blue'],
            ['name' => 'tengerészkék', 'name_en' => 'navy', 'slug' => 'navy'],
            ['name' => 'égszínkék', 'name_en' => 'sky blue', 'slug' => 'sky-blue'],
            ['name' => 'királykék', 'name_en' => 'royal blue', 'slug' => 'royal-blue'],
            ['name' => 'világoskék', 'name_en' => 'light blue', 'slug' => 'light-blue'],
            ['name' => 'zöld', 'name_en' => 'green', 'slug' => 'green'],
            ['name' => 'sötétzöld', 'name_en' => 'dark green', 'slug' => 'dark-green'],
            ['name' => 'olívazöld', 'name_en' => 'olive', 'slug' => 'olive'],
            ['name' => 'khaki', 'name_en' => 'khaki', 'slug' => 'khaki'],
            ['name' => 'piros', 'name_en' => 'red', 'slug' => 'red'],
            ['name' => 'rózsaszín', 'name_en' => 'pink', 'slug' => 'pink'],
            ['name' => 'bordó', 'name_en' => 'burgundy', 'slug' => 'burgundy'],
            ['name' => 'korall', 'name_en' => 'coral', 'slug' => 'coral'],
            ['name' => 'sárga', 'name_en' => 'yellow', 'slug' => 'yellow'],
            ['name' => 'narancssárga', 'name_en' => 'orange', 'slug' => 'orange'],
            ['name' => 'mustársárga', 'name_en' => 'mustard', 'slug' => 'mustard'],
            ['name' => 'mélyokker', 'name_en' => 'deep ochre', 'slug' => 'deep-ochre'],
            ['name' => 'barna', 'name_en' => 'brown', 'slug' => 'brown'],
            ['name' => 'bézs', 'name_en' => 'beige', 'slug' => 'beige'],
            ['name' => 'krémszínű', 'name_en' => 'cream', 'slug' => 'cream'],
            ['name' => 'cserszínű', 'name_en' => 'tan', 'slug' => 'tan'],
            ['name' => 'csokoládé', 'name_en' => 'chocolate', 'slug' => 'chocolate'],
            ['name' => 'lila', 'name_en' => 'purple', 'slug' => 'purple'],
            ['name' => 'arany', 'name_en' => 'gold', 'slug' => 'gold'],
            ['name' => 'ezüst', 'name_en' => 'silver', 'slug' => 'silver'],
            ['name' => 'zabpehely', 'name_en' => 'oatmeal', 'slug' => 'oatmeal'],
            ['name' => 'vakondszín', 'name_en' => 'taupe', 'slug' => 'taupe'],
            ['name' => 'smaragdzöld', 'name_en' => 'emerald green', 'slug' => 'emerald-green'],
            ['name' => 'levendula', 'name_en' => 'lavender', 'slug' => 'lavender'],
            ['name' => 'türkiz', 'name_en' => 'turquoise', 'slug' => 'turquoise'],
            ['name' => 'menta', 'name_en' => 'mint', 'slug' => 'mint'],
            ['name' => 'terrakotta', 'name_en' => 'terracotta', 'slug' => 'terracotta'],
            ['name' => 'fukszia', 'name_en' => 'fuchsia', 'slug' => 'fuchsia'],
            ['name' => 'indigó', 'name_en' => 'indigo', 'slug' => 'indigo'],
            ['name' => 'bronz', 'name_en' => 'bronze', 'slug' => 'bronze'],
            ['name' => 'réz', 'name_en' => 'copper', 'slug' => 'copper'],
            ['name' => 'többszínű', 'name_en' => 'multi-color', 'slug' => 'multi-color'],
            ['name' => 'színátmenetes', 'name_en' => 'gradient / ombre', 'slug' => 'gradient'],
        ];

        $tags['fit'] = [
            ['name' => 'regular', 'name_en' => 'regular fit', 'slug' => 'regular-fit'],
            ['name' => 'slim', 'name_en' => 'slim fit', 'slug' => 'slim-fit'],
            ['name' => 'skinny', 'name_en' => 'skinny fit', 'slug' => 'skinny-fit'],
            ['name' => 'bő', 'name_en' => 'loose fit', 'slug' => 'loose-fit'],
            ['name' => 'oversized', 'name_en' => 'oversized', 'slug' => 'oversized'],
            ['name' => 'egyenes', 'name_en' => 'straight fit', 'slug' => 'straight-fit'],
            ['name' => 'comfort', 'name_en' => 'comfort fit', 'slug' => 'comfort-fit'],
            ['name' => 'relaxed', 'name_en' => 'relaxed fit', 'slug' => 'relaxed-fit'],
            ['name' => 'tapered', 'name_en' => 'tapered fit', 'slug' => 'tapered-fit'],
            ['name' => 'bootcut', 'name_en' => 'bootcut', 'slug' => 'bootcut'],
            ['name' => 'magas derekú', 'name_en' => 'high waist', 'slug' => 'high-waist'],
            ['name' => 'szerelt', 'name_en' => 'fitted', 'slug' => 'fitted'],
            ['name' => 'közepes derék', 'name_en' => 'mid rise', 'slug' => 'mid-rise'],
            ['name' => 'bő szárú', 'name_en' => 'wide leg', 'slug' => 'wide-leg'],
            ['name' => 'alacsony derekú', 'name_en' => 'low rise', 'slug' => 'low-rise'],
            ['name' => 'testhezálló', 'name_en' => 'bodycon', 'slug' => 'bodycon'],
            ['name' => 'A-vonalú', 'name_en' => 'A-line', 'slug' => 'a-line'],
            ['name' => 'rövidített', 'name_en' => 'cropped', 'slug' => 'cropped'],
            ['name' => 'hosszú', 'name_en' => 'full length', 'slug' => 'full-length'],
            ['name' => '7/8-os hossz', 'name_en' => '7/8 length', 'slug' => '7-8-length'],
            ['name' => 'térdig érő', 'name_en' => 'knee-length', 'slug' => 'knee-length'],
            ['name' => 'combközépig érő', 'name_en' => 'thigh-length / mid-thigh', 'slug' => 'thigh-length'],
            ['name' => 'maxi hossz', 'name_en' => 'maxi length', 'slug' => 'maxi-length'],
            ['name' => 'midi hossz', 'name_en' => 'midi length', 'slug' => 'midi-length'],
            ['name' => 'mini hossz', 'name_en' => 'mini length', 'slug' => 'mini-length'],
            ['name' => 'szűkülő szárú', 'name_en' => 'tapered leg', 'slug' => 'tapered-leg'],
            ['name' => 'harang szabású', 'name_en' => 'flare / bell bottom', 'slug' => 'flare-leg'],
            ['name' => 'empire szabás', 'name_en' => 'empire waist', 'slug' => 'empire-waist'],
        ];

        $tags['style'] = [
            ['name' => 'alkalmi', 'name_en' => 'casual', 'slug' => 'casual'],
            ['name' => 'elegáns', 'name_en' => 'elegant', 'slug' => 'elegant'],
            ['name' => 'üzleti', 'name_en' => 'business formal', 'slug' => 'business-formal'],
            ['name' => 'smart casual', 'name_en' => 'smart casual', 'slug' => 'smart-casual'],
            ['name' => 'sportos', 'name_en' => 'sporty', 'slug' => 'sporty'],
            ['name' => 'utcai', 'name_en' => 'streetwear', 'slug' => 'streetwear'],
            ['name' => 'vintage', 'name_en' => 'vintage', 'slug' => 'vintage'],
            ['name' => 'rockos', 'name_en' => 'rock', 'slug' => 'rock'],
            ['name' => 'grunge', 'name_en' => 'grunge', 'slug' => 'grunge'],
            ['name' => 'minimalista', 'name_en' => 'minimalist', 'slug' => 'minimalist'],
            ['name' => 'klasszikus', 'name_en' => 'classic', 'slug' => 'classic'],
            ['name' => 'trendi', 'name_en' => 'trendy', 'slug' => 'trendy'],
            ['name' => 'időtlen', 'name_en' => 'timeless', 'slug' => 'timeless'],
            ['name' => 'egyszerű', 'name_en' => 'simple', 'slug' => 'simple'],
            ['name' => 'bohém', 'name_en' => 'boho / bohemian', 'slug' => 'boho'],
            ['name' => 'preppy', 'name_en' => 'preppy', 'slug' => 'preppy'],
            ['name' => 'modern', 'name_en' => 'modern', 'slug' => 'modern'],
            ['name' => 'futurisztikus', 'name_en' => 'futuristic', 'slug' => 'futuristic'],
            ['name' => 'lezser', 'name_en' => 'laid-back', 'slug' => 'laid-back'],
            ['name' => 'sikkes', 'name_en' => 'chic', 'slug' => 'chic'],
            ['name' => 'légies', 'name_en' => 'flowy', 'slug' => 'flowy'],
            ['name' => 'jól eső', 'name_en' => 'drapey', 'slug' => 'drapey'],
            ['name' => 'gótikus', 'name_en' => 'gothic', 'slug' => 'gothic'],
            ['name' => 'punk', 'name_en' => 'punk', 'slug' => 'punk'],
            ['name' => 'katonai', 'name_en' => 'military', 'slug' => 'military'],
            ['name' => 'tengerész', 'name_en' => 'nautical', 'slug' => 'nautical'],
            ['name' => 'etno', 'name_en' => 'ethnic', 'slug' => 'ethnic'],
            ['name' => 'art deco', 'name_en' => 'art deco', 'slug' => 'art-deco'],
            ['name' => 'athleisure', 'name_en' => 'athleisure', 'slug' => 'athleisure'],
            ['name' => 'munkaruházat', 'name_en' => 'utility / workwear aesthetic', 'slug' => 'utility-style'],
        ];

        $tags['pattern'] = [
            ['name' => 'egyszínű', 'name_en' => 'solid color', 'slug' => 'solid-color'],
            ['name' => 'csíkos', 'name_en' => 'striped', 'slug' => 'striped'],
            ['name' => 'kockás', 'name_en' => 'checked', 'slug' => 'checked'],
            ['name' => 'pöttyös', 'name_en' => 'dotted', 'slug' => 'dotted'],
            ['name' => 'virágos', 'name_en' => 'floral', 'slug' => 'floral'],
            ['name' => 'mintás', 'name_en' => 'patterned', 'slug' => 'patterned'],
            ['name' => 'állatmintás', 'name_en' => 'animal print', 'slug' => 'animal-print'],
            ['name' => 'geometrikus', 'name_en' => 'geometric', 'slug' => 'geometric'],
            ['name' => 'absztrakt', 'name_en' => 'abstract', 'slug' => 'abstract'],
            ['name' => 'paisley', 'name_en' => 'paisley', 'slug' => 'paisley'],
            ['name' => 'tereptarka', 'name_en' => 'camouflage / camo', 'slug' => 'camouflage'],
            ['name' => 'grafikus', 'name_en' => 'graphic print', 'slug' => 'graphic-print'],
            ['name' => 'botanikus', 'name_en' => 'botanical print', 'slug' => 'botanical-print'],
            ['name' => 'skótkockás', 'name_en' => 'tartan / plaid', 'slug' => 'tartan'],
            ['name' => 'tyúkláb mintás', 'name_en' => 'houndstooth', 'slug' => 'houndstooth'],
            ['name' => 'logó mintás', 'name_en' => 'logo print', 'slug' => 'logo-print'],
            ['name' => 'szöveges', 'name_en' => 'text print', 'slug' => 'text-print'],
            ['name' => 'csíkos (vertikális)', 'name_en' => 'vertical stripes', 'slug' => 'vertical-stripes'],
            ['name' => 'csíkos (horizontális)', 'name_en' => 'horizontal stripes', 'slug' => 'horizontal-stripes'],
            ['name' => 'batikolt', 'name_en' => 'tie-dye', 'slug' => 'tie-dye'],
        ];

        $tags['material'] = [
            ['name' => 'pamut', 'name_en' => 'cotton', 'slug' => 'cotton'],
            ['name' => 'farmer', 'name_en' => 'denim', 'slug' => 'denim'],
            ['name' => 'bőr', 'name_en' => 'leather', 'slug' => 'leather'],
            ['name' => 'műbőr', 'name_en' => 'faux leather', 'slug' => 'faux-leather'],
            ['name' => 'gyapjú', 'name_en' => 'wool', 'slug' => 'wool'],
            ['name' => 'merinó', 'name_en' => 'merino wool', 'slug' => 'merino-wool'],
            ['name' => 'poliészter', 'name_en' => 'polyester', 'slug' => 'polyester'],
            ['name' => 'len', 'name_en' => 'linen', 'slug' => 'linen'],
            ['name' => 'lenkeverék', 'name_en' => 'linen blend', 'slug' => 'linen-blend'],
            ['name' => 'selyem', 'name_en' => 'silk', 'slug' => 'silk'],
            ['name' => 'szintetikus', 'name_en' => 'synthetic', 'slug' => 'synthetic'],
            ['name' => 'vászon', 'name_en' => 'canvas', 'slug' => 'canvas'],
            ['name' => 'tweed', 'name_en' => 'tweed', 'slug' => 'tweed'],
            ['name' => 'textil', 'name_en' => 'textile', 'slug' => 'textile'],
            ['name' => 'velúr', 'name_en' => 'suede', 'slug' => 'suede'],
            ['name' => 'selyemkeverék', 'name_en' => 'silk blend', 'slug' => 'silk-blend'],
            ['name' => 'kordbársony', 'name_en' => 'corduroy', 'slug' => 'corduroy'],
            ['name' => 'bársony', 'name_en' => 'velvet', 'slug' => 'velvet'],
            ['name' => 'viszkóz', 'name_en' => 'viscose / rayon', 'slug' => 'viscose'],
            ['name' => 'nylon', 'name_en' => 'nylon', 'slug' => 'nylon'],
            ['name' => 'spandex', 'name_en' => 'spandex / elastane', 'slug' => 'spandex'],
            ['name' => 'kasmír', 'name_en' => 'cashmere', 'slug' => 'cashmere'],
            ['name' => 'műszőrme', 'name_en' => 'faux fur', 'slug' => 'faux-fur'],
            ['name' => 'csipke', 'name_en' => 'lace', 'slug' => 'lace'],
            ['name' => 'gyapjúkeverék', 'name_en' => 'wool blend', 'slug' => 'wool-blend'],
            ['name' => 'pamutkeverék', 'name_en' => 'cotton blend', 'slug' => 'cotton-blend'],
            ['name' => 'szatén', 'name_en' => 'satin', 'slug' => 'satin'],
            ['name' => 'tüll', 'name_en' => 'tulle', 'slug' => 'tulle'],
            ['name' => 'organza', 'name_en' => 'organza', 'slug' => 'organza'],
            ['name' => 'krepp', 'name_en' => 'crepe', 'slug' => 'crepe'],
            ['name' => 'polár', 'name_en' => 'fleece', 'slug' => 'fleece'],
            ['name' => 'neoprén', 'name_en' => 'neoprene', 'slug' => 'neoprene'],
            ['name' => 'hálós', 'name_en' => 'mesh', 'slug' => 'mesh'],
            ['name' => 'gumi', 'name_en' => 'rubber', 'slug' => 'rubber'],
            ['name' => 'fém', 'name_en' => 'metal', 'slug' => 'metal'],
            ['name' => 'műanyag', 'name_en' => 'plastic', 'slug' => 'plastic'],
        ];

        $tags['detail'] = [
            ['name' => 'vékony', 'name_en' => 'lightweight', 'slug' => 'lightweight'],
            ['name' => 'vastag', 'name_en' => 'heavyweight', 'slug' => 'heavyweight'],
            ['name' => 'kötött', 'name_en' => 'knitted', 'slug' => 'knitted'],
            ['name' => 'hímzett', 'name_en' => 'embroidered', 'slug' => 'embroidered'],
            ['name' => 'gombos', 'name_en' => 'button-up', 'slug' => 'button-up'],
            ['name' => 'cipzáras', 'name_en' => 'zip-up', 'slug' => 'zip-up'],
            ['name' => 'kapucnis', 'name_en' => 'hooded', 'slug' => 'hooded'],
            ['name' => 'galléros', 'name_en' => 'collared', 'slug' => 'collared'],
            ['name' => 'magas nyakú', 'name_en' => 'high neck', 'slug' => 'high-neck'],
            ['name' => 'kereknyakú', 'name_en' => 'crew-neck', 'slug' => 'crew-neck'],
            ['name' => 'V-nyakú', 'name_en' => 'V-neck', 'slug' => 'v-neck'],
            ['name' => 'zsebes', 'name_en' => 'pocketed', 'slug' => 'pocketed'],
            ['name' => 'szaggatott', 'name_en' => 'ripped', 'slug' => 'ripped'],
            ['name' => 'koptatott', 'name_en' => 'washed', 'slug' => 'washed'],
            ['name' => 'fényes', 'name_en' => 'shiny', 'slug' => 'shiny'],
            ['name' => 'matt', 'name_en' => 'matte', 'slug' => 'matte'],
            ['name' => 'vízlepergető', 'name_en' => 'water-repellent', 'slug' => 'water-repellent'],
            ['name' => 'oxford', 'name_en' => 'oxford weave', 'slug' => 'oxford-weave'],
            ['name' => 'selymes', 'name_en' => 'silky', 'slug' => 'silky'],
            ['name' => 'strukturált', 'name_en' => 'structured', 'slug' => 'structured'],
            ['name' => 'vastag kötött', 'name_en' => 'heavy knit', 'slug' => 'heavy-knit'],
            ['name' => 'texturált', 'name_en' => 'textured', 'slug' => 'textured'],
            ['name' => 'magas derekú (detail)', 'name_en' => 'high-waisted (detail)', 'slug' => 'high-waisted-detail'],
            ['name' => 'légáteresztő', 'name_en' => 'breathable', 'slug' => 'breathable'],
            ['name' => 'sima / letisztult', 'name_en' => 'sleek', 'slug' => 'sleek'],
            ['name' => 'finom', 'name_en' => 'delicate', 'slug' => 'delicate'],
            ['name' => 'rétegezhető', 'name_en' => 'layering piece', 'slug' => 'layering-piece'],
            ['name' => 'finom varrású', 'name_en' => 'minimal stitching', 'slug' => 'minimal-stitching'],
            ['name' => 'steppelt', 'name_en' => 'quilted', 'slug' => 'quilted'],
            ['name' => 'fodros', 'name_en' => 'ruffled', 'slug' => 'ruffled'],
            ['name' => 'megkötős', 'name_en' => 'tie-front / wrap', 'slug' => 'tie-detail'],
            ['name' => 'kivágott', 'name_en' => 'cut-out', 'slug' => 'cut-out'],
            ['name' => 'aszimmetrikus', 'name_en' => 'asymmetric', 'slug' => 'asymmetric'],
            ['name' => 'vízálló', 'name_en' => 'waterproof', 'slug' => 'waterproof'],
            ['name' => 'húzózsinóros', 'name_en' => 'drawstring', 'slug' => 'drawstring'],
            ['name' => 'rakott', 'name_en' => 'pleated', 'slug' => 'pleated'],
            ['name' => 'szegecses', 'name_en' => 'studded', 'slug' => 'studded'],
            ['name' => 'flitteres', 'name_en' => 'sequined', 'slug' => 'sequined'],
            ['name' => 'gyöngyös', 'name_en' => 'beaded', 'slug' => 'beaded'],
            ['name' => 'patentos', 'name_en' => 'snap button', 'slug' => 'snap-button'],
            ['name' => 'tépőzáras', 'name_en' => 'velcro', 'slug' => 'velcro'],
            ['name' => 'cipőfűzős', 'name_en' => 'laced', 'slug' => 'laced'],
            ['name' => 'válltöméses', 'name_en' => 'shoulder pads', 'slug' => 'shoulder-pads'],
            ['name' => 'puffos ujjú', 'name_en' => 'puff sleeve', 'slug' => 'puff-sleeve'],
            ['name' => 'denevérujjú', 'name_en' => 'batwing sleeve', 'slug' => 'batwing-sleeve'],
            ['name' => 'harangujjú', 'name_en' => 'bell sleeve', 'slug' => 'bell-sleeve'],
            ['name' => 'rövid ujjú', 'name_en' => 'short sleeve', 'slug' => 'short-sleeve'],
            ['name' => 'hosszú ujjú', 'name_en' => 'long sleeve', 'slug' => 'long-sleeve'],
            ['name' => 'ujjatlan', 'name_en' => 'sleeveless', 'slug' => 'sleeveless'],
            ['name' => 'ejtett vállú', 'name_en' => 'drop shoulder', 'slug' => 'drop-shoulder'],
            ['name' => 'csónaknyakú', 'name_en' => 'boat neck', 'slug' => 'boat-neck'],
            ['name' => 'szívkivágású', 'name_en' => 'sweetheart neckline', 'slug' => 'sweetheart-neckline'],
            ['name' => 'váll nélküli', 'name_en' => 'off-shoulder', 'slug' => 'off-shoulder'],
            ['name' => 'hasított', 'name_en' => 'slit', 'slug' => 'slit'],
            ['name' => 'dupla soros', 'name_en' => 'double-breasted', 'slug' => 'double-breasted'],
            ['name' => 'egysoros', 'name_en' => 'single-breasted', 'slug' => 'single-breasted'],
            ['name' => 'nyitott hátú', 'name_en' => 'open back', 'slug' => 'open-back'],
            ['name' => 'rugalmas', 'name_en' => 'stretch', 'slug' => 'stretch'],
        ];

        $tags['season'] = [
            ['name' => 'nyári', 'name_en' => 'summer', 'slug' => 'summer'],
            ['name' => 'téli', 'name_en' => 'winter', 'slug' => 'winter'],
            ['name' => 'tavaszi', 'name_en' => 'spring', 'slug' => 'spring'],
            ['name' => 'őszi', 'name_en' => 'autumn', 'slug' => 'autumn'],
            ['name' => 'átmeneti', 'name_en' => 'transitional', 'slug' => 'transitional'],
            ['name' => 'egész évben', 'name_en' => 'all-season', 'slug' => 'all-season'],
        ];

        $tags['brand'] = [
            ['name' => 'Nike', 'name_en' => 'Nike', 'slug' => 'nike'],
            ['name' => 'Adidas', 'name_en' => 'Adidas', 'slug' => 'adidas'],
            ['name' => 'Puma', 'name_en' => 'Puma', 'slug' => 'puma'],
            ['name' => 'Levi\'s', 'name_en' => 'Levi\'s', 'slug' => 'levis'],
            ['name' => 'Tommy Hilfiger', 'name_en' => 'Tommy Hilfiger', 'slug' => 'tommy-hilfiger'],
            ['name' => 'Calvin Klein', 'name_en' => 'Calvin Klein', 'slug' => 'calvin-klein'],
            ['name' => 'Zara', 'name_en' => 'Zara', 'slug' => 'zara'],
            ['name' => 'H&M', 'name_en' => 'H&M', 'slug' => 'hm'],
            ['name' => 'Gucci', 'name_en' => 'Gucci', 'slug' => 'gucci'],
            ['name' => 'Prada', 'name_en' => 'Prada', 'slug' => 'prada'],
            ['name' => 'Polo Ralph Lauren', 'name_en' => 'Polo Ralph Lauren', 'slug' => 'polo-ralph-lauren'],
            ['name' => 'Hugo Boss', 'name_en' => 'Hugo Boss', 'slug' => 'hugo-boss'],
            ['name' => 'Boss', 'name_en' => 'Boss', 'slug' => 'boss'],
            ['name' => 'GANT', 'name_en' => 'Gant', 'slug' => 'gant'],
            ['name' => 'Lacoste', 'name_en' => 'Lacoste', 'slug' => 'lacoste'],
            ['name' => 'Guess', 'name_en' => 'Guess', 'slug' => 'guess'],
            ['name' => 'Dr. Martens', 'name_en' => 'Dr. Martens', 'slug' => 'dr-martens'],
            ['name' => 'Timberland', 'name_en' => 'Timberland', 'slug' => 'timberland'],
            ['name' => 'UGG', 'name_en' => 'UGG', 'slug' => 'ugg'],
            ['name' => 'Clarks', 'name_en' => 'Clarks', 'slug' => 'clarks'],
            ['name' => 'Red Wing', 'name_en' => 'Red Wing Shoes', 'slug' => 'red-wing'],
            ['name' => 'Carhartt', 'name_en' => 'Carhartt WIP', 'slug' => 'carhartt-wip'],
            ['name' => 'Dickies', 'name_en' => 'Dickies', 'slug' => 'dickies'],
             ['name' => 'The North Face', 'name_en' => 'The North Face', 'slug' => 'the-north-face'],
             ['name' => 'Patagonia', 'name_en' => 'Patagonia', 'slug' => 'patagonia'],
             ['name' => 'Vans', 'name_en' => 'Vans', 'slug' => 'vans'],
        ];

        $tags['occasion'] = [
            ['name' => 'buli', 'name_en' => 'party', 'slug' => 'party'],
            ['name' => 'esküvő', 'name_en' => 'wedding', 'slug' => 'wedding'],
            ['name' => 'munka', 'name_en' => 'work', 'slug' => 'work'],
            ['name' => 'hétvége', 'name_en' => 'weekend', 'slug' => 'weekend'],
            ['name' => 'utazás', 'name_en' => 'travel', 'slug' => 'travel'],
            ['name' => 'sport', 'name_en' => 'sport', 'slug' => 'sport'],
            ['name' => 'otthoni', 'name_en' => 'lounge', 'slug' => 'lounge'],
            ['name' => 'kerti parti', 'name_en' => 'garden party', 'slug' => 'garden-party'],
            ['name' => 'hivatalos esemény', 'name_en' => 'formal event', 'slug' => 'formal-event'],
            ['name' => 'randi', 'name_en' => 'date night', 'slug' => 'date-night'],
            ['name' => 'fesztivál', 'name_en' => 'festival', 'slug' => 'festival'],
            ['name' => 'strand', 'name_en' => 'beach', 'slug' => 'beach'],
            ['name' => 'iskola', 'name_en' => 'school', 'slug' => 'school'],
        ];

        // Use sparingly, prefer specific types
        // $tags['other'] = [
        //     // ...
        // ];


        $tagsToInsert = [];
        $now = now();
        $slugs = [];

        foreach ($tags as $type => $tagList) {
            foreach ($tagList as $tagData) {
                if (empty($tagData['name']) || empty($tagData['name_en']) || empty($tagData['slug'])) {
                    Log::error("TagSeeder: Incomplete tag definition skipped.", ['type' => $type] + $tagData);
                    $this->command->error("TagSeeder: Skipping tag with missing name/name_en/slug in type '{$type}'. Data: " . json_encode($tagData));
                    continue;
                }

                if (isset($slugs[$tagData['slug']])) {
                    Log::error("TagSeeder: Duplicate slug '{$tagData['slug']}' found in seeder data. Skipping.", ['type' => $type] + $tagData);
                    $this->command->error("TagSeeder: Duplicate slug '{$tagData['slug']}' found. Skipping tag '{$tagData['name']}'.");
                    continue;
                }
                $slugs[$tagData['slug']] = true;


                $tagsToInsert[] = [
                    'name' => $tagData['name'],
                    'name_en' => $tagData['name_en'],
                    'type' => $type,
                    'slug' => $tagData['slug'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        try {
            foreach (array_chunk($tagsToInsert, 200) as $chunk) {
                DB::table('tags')->insert($chunk);
            }
            $this->command->info('Tags seeded successfully (' . count($tagsToInsert) . ' entries).');
        } catch (\Exception $e) {
            Log::error("TagSeeder: Error during tag insertion.", ['error' => $e->getMessage()]);
            $this->command->error('TagSeeder: Error during tag insertion. Check logs. Error: ' . $e->getMessage());
        }
        $this->command->info('TagSeeder finished.');
    }
}
