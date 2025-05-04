<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Log;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('Starting CategorySeeder...');

        Schema::disableForeignKeyConstraints();
        DB::statement('TRUNCATE TABLE categories RESTART IDENTITY CASCADE;');
        Schema::enableForeignKeyConstraints();
        $this->command->info('Categories table truncated.');

        $mainCategoriesData = [
            ['name' => 'Felső', 'name_en' => 'Top', 'slug' => 'top'],
            ['name' => 'Alsó', 'name_en' => 'Bottom', 'slug' => 'bottom'],
            ['name' => 'Felsőruházat', 'name_en' => 'Outerwear', 'slug' => 'outerwear'],
            ['name' => 'Ruha & Öltöny', 'name_en' => 'Dress & Suit', 'slug' => 'dress-suit'],
            ['name' => 'Lábbeli', 'name_en' => 'Footwear', 'slug' => 'footwear'],
            ['name' => 'Kiegészítő', 'name_en' => 'Accessory', 'slug' => 'accessory'],
            ['name' => 'Fehérnemű & Otthoni', 'name_en' => 'Underwear & Loungewear', 'slug' => 'underwear-loungewear'],
            ['name' => 'Fürdőruha', 'name_en' => 'Swimwear', 'slug' => 'swimwear'],
             ['name' => 'Sportruházat', 'name_en' => 'Sportswear', 'slug' => 'sportswear'],
             ['name' => 'Munkaruha', 'name_en' => 'Workwear', 'slug' => 'workwear'],
        ];

        $mainCategorySlugToId = [];
        $now = now();
        $mainCategoriesToInsert = [];
        foreach ($mainCategoriesData as $data) {
            $data['created_at'] = $now;
            $data['updated_at'] = $now;
            $data['parent_id'] = null;
            $mainCategoriesToInsert[] = $data;
        }

        DB::table('categories')->insert($mainCategoriesToInsert);

        $insertedMains = DB::table('categories')->whereNull('parent_id')->get();
        foreach ($insertedMains as $main) {
            $mainCategorySlugToId[$main->slug] = $main->id;
        }
        $this->command->info('Main categories seeded (' . count($mainCategoriesToInsert) . ').');

        $subCategoriesData = [
            ['name' => 'Póló', 'name_en' => 'T-shirt', 'parent_slug' => 'top', 'slug' => 't-shirt'],
            ['name' => 'Ing', 'name_en' => 'Shirt', 'parent_slug' => 'top', 'slug' => 'shirt'],
            ['name' => 'Pulóver', 'name_en' => 'Sweater', 'parent_slug' => 'top', 'slug' => 'sweater'],
            ['name' => 'Kapucnis pulóver', 'name_en' => 'Hoodie', 'parent_slug' => 'top', 'slug' => 'hoodie'],
            ['name' => 'Top', 'name_en' => 'Tank Top', 'parent_slug' => 'top', 'slug' => 'tank-top'],
            ['name' => 'Blúz', 'name_en' => 'Blouse', 'parent_slug' => 'top', 'slug' => 'blouse'],
            ['name' => 'Pólóing', 'name_en' => 'Polo Shirt', 'parent_slug' => 'top', 'slug' => 'polo-shirt'],
            ['name' => 'Hosszú ujjú póló', 'name_en' => 'Long Sleeve T-shirt', 'parent_slug' => 'top', 'slug' => 'long-sleeve-t-shirt'],
            ['name' => 'Garbó', 'name_en' => 'Turtleneck', 'parent_slug' => 'top', 'slug' => 'turtleneck'],
            ['name' => 'Body', 'name_en' => 'Bodysuit', 'parent_slug' => 'top', 'slug' => 'bodysuit'],
            ['name' => 'Tunika', 'name_en' => 'Tunic', 'parent_slug' => 'top', 'slug' => 'tunic'],
            ['name' => 'Crop top', 'name_en' => 'Crop Top', 'parent_slug' => 'top', 'slug' => 'crop-top'],

            ['name' => 'Farmer', 'name_en' => 'Jeans', 'parent_slug' => 'bottom', 'slug' => 'jeans'],
            ['name' => 'Nadrág', 'name_en' => 'Trousers', 'parent_slug' => 'bottom', 'slug' => 'trousers'],
            ['name' => 'Melegítőnadrág', 'name_en' => 'Joggers', 'parent_slug' => 'bottom', 'slug' => 'joggers'],
            ['name' => 'Rövidnadrág', 'name_en' => 'Shorts', 'parent_slug' => 'bottom', 'slug' => 'shorts'],
            ['name' => 'Szoknya', 'name_en' => 'Skirt', 'parent_slug' => 'bottom', 'slug' => 'skirt'],
            ['name' => 'Leggings', 'name_en' => 'Leggings', 'parent_slug' => 'bottom', 'slug' => 'leggings'],
            ['name' => 'Chino nadrág', 'name_en' => 'Chino', 'parent_slug' => 'bottom', 'slug' => 'chino'],
            ['name' => 'Cargo nadrág', 'name_en' => 'Cargo Pants', 'parent_slug' => 'bottom', 'slug' => 'cargo-pants'],
            ['name' => 'Háremnadrág', 'name_en' => 'Harem Pants', 'parent_slug' => 'bottom', 'slug' => 'harem-pants'],
            ['name' => 'Palazzo nadrág', 'name_en' => 'Palazzo Pants', 'parent_slug' => 'bottom', 'slug' => 'palazzo-pants'],
            ['name' => 'Culotte', 'name_en' => 'Culottes', 'parent_slug' => 'bottom', 'slug' => 'culottes'],
            ['name' => 'Szivarnadrág', 'name_en' => 'Cigarette Pants', 'parent_slug' => 'bottom', 'slug' => 'cigarette-pants'],
            ['name' => 'Maxiszoknya', 'name_en' => 'Maxi Skirt', 'parent_slug' => 'bottom', 'slug' => 'maxi-skirt'],
            ['name' => 'Midiszoknya', 'name_en' => 'Midi Skirt', 'parent_slug' => 'bottom', 'slug' => 'midi-skirt'],
            ['name' => 'Miniszoknya', 'name_en' => 'Mini Skirt', 'parent_slug' => 'bottom', 'slug' => 'mini-skirt'],
            ['name' => 'Ceruzaszoknya', 'name_en' => 'Pencil Skirt', 'parent_slug' => 'bottom', 'slug' => 'pencil-skirt'],
            ['name' => 'Rakott szoknya', 'name_en' => 'Pleated Skirt', 'parent_slug' => 'bottom', 'slug' => 'pleated-skirt'],

            ['name' => 'Kabát', 'name_en' => 'Coat', 'parent_slug' => 'outerwear', 'slug' => 'coat'],
            ['name' => 'Dzseki', 'name_en' => 'Jacket', 'parent_slug' => 'outerwear', 'slug' => 'jacket'],
            ['name' => 'Kardigán', 'name_en' => 'Cardigan', 'parent_slug' => 'outerwear', 'slug' => 'cardigan'],
            ['name' => 'Mellény', 'name_en' => 'Vest', 'parent_slug' => 'outerwear', 'slug' => 'vest'],
            ['name' => 'Blézer', 'name_en' => 'Blazer', 'parent_slug' => 'outerwear', 'slug' => 'blazer'],
            ['name' => 'Széldzseki', 'name_en' => 'Windbreaker', 'parent_slug' => 'outerwear', 'slug' => 'windbreaker'],
            ['name' => 'Bomberdzseki', 'name_en' => 'Bomber Jacket', 'parent_slug' => 'outerwear', 'slug' => 'bomber-jacket'],
            ['name' => 'Farmerdzseki', 'name_en' => 'Denim Jacket', 'parent_slug' => 'outerwear', 'slug' => 'denim-jacket'],
            ['name' => 'Bőrdzseki', 'name_en' => 'Leather Jacket', 'parent_slug' => 'outerwear', 'slug' => 'leather-jacket'],
            ['name' => 'Esőkabát', 'name_en' => 'Raincoat', 'parent_slug' => 'outerwear', 'slug' => 'raincoat'],
            ['name' => 'Trenchcoat', 'name_en' => 'Trench Coat', 'parent_slug' => 'outerwear', 'slug' => 'trench-coat'],
            ['name' => 'Pehelykabát', 'name_en' => 'Puffer Jacket / Down Jacket', 'parent_slug' => 'outerwear', 'slug' => 'puffer-jacket'],
            ['name' => 'Steppelt dzseki', 'name_en' => 'Quilted Jacket', 'parent_slug' => 'outerwear', 'slug' => 'quilted-jacket'],
            ['name' => 'Parka', 'name_en' => 'Parka', 'parent_slug' => 'outerwear', 'slug' => 'parka'],
            ['name' => 'Poncsó', 'name_en' => 'Poncho', 'parent_slug' => 'outerwear', 'slug' => 'poncho'],
            ['name' => 'Köpeny', 'name_en' => 'Cape', 'parent_slug' => 'outerwear', 'slug' => 'cape'],
            ['name' => 'Irhakabát', 'name_en' => 'Shearling Coat', 'parent_slug' => 'outerwear', 'slug' => 'shearling-coat'],

            ['name' => 'Egyberuha', 'name_en' => 'Dress', 'parent_slug' => 'dress-suit', 'slug' => 'dress'],
            ['name' => 'Overál', 'name_en' => 'Jumpsuit', 'parent_slug' => 'dress-suit', 'slug' => 'jumpsuit'],
            ['name' => 'Playsuit', 'name_en' => 'Playsuit', 'parent_slug' => 'dress-suit', 'slug' => 'playsuit'],
            ['name' => 'Öltöny', 'name_en' => 'Suit', 'parent_slug' => 'dress-suit', 'slug' => 'suit'],
            ['name' => 'Zakó', 'name_en' => 'Suit Jacket', 'parent_slug' => 'dress-suit', 'slug' => 'suit-jacket'],
            ['name' => 'Öltönynadrág', 'name_en' => 'Suit Trousers', 'parent_slug' => 'dress-suit', 'slug' => 'suit-trousers'],
            ['name' => 'Maxiruha', 'name_en' => 'Maxi Dress', 'parent_slug' => 'dress-suit', 'slug' => 'maxi-dress'],
            ['name' => 'Midiruha', 'name_en' => 'Midi Dress', 'parent_slug' => 'dress-suit', 'slug' => 'midi-dress'],
            ['name' => 'Miniruha', 'name_en' => 'Mini Dress', 'parent_slug' => 'dress-suit', 'slug' => 'mini-dress'],
            ['name' => 'Koktélruha', 'name_en' => 'Cocktail Dress', 'parent_slug' => 'dress-suit', 'slug' => 'cocktail-dress'],
            ['name' => 'Estélyi ruha', 'name_en' => 'Evening Gown', 'parent_slug' => 'dress-suit', 'slug' => 'evening-gown'],
            ['name' => 'Ing ruha', 'name_en' => 'Shirt Dress', 'parent_slug' => 'dress-suit', 'slug' => 'shirt-dress'],
            ['name' => 'Szmoking', 'name_en' => 'Tuxedo', 'parent_slug' => 'dress-suit', 'slug' => 'tuxedo'],
            ['name' => 'Öltöny mellény', 'name_en' => 'Suit Vest / Waistcoat', 'parent_slug' => 'dress-suit', 'slug' => 'suit-vest'],

            ['name' => 'Cipő', 'name_en' => 'Shoe', 'parent_slug' => 'footwear', 'slug' => 'shoe'],
            ['name' => 'Sportcipő', 'name_en' => 'Sneaker', 'parent_slug' => 'footwear', 'slug' => 'sneaker'],
            ['name' => 'Bakancs', 'name_en' => 'Ankle Boot', 'parent_slug' => 'footwear', 'slug' => 'ankle-boot'],
            ['name' => 'Csizma', 'name_en' => 'Tall Boot', 'parent_slug' => 'footwear', 'slug' => 'tall-boot'],
            ['name' => 'Szandál', 'name_en' => 'Sandal', 'parent_slug' => 'footwear', 'slug' => 'sandal'],
            ['name' => 'Papucs', 'name_en' => 'Slipper', 'parent_slug' => 'footwear', 'slug' => 'slipper'],
            ['name' => 'Flip-flop', 'name_en' => 'Flip-flop', 'parent_slug' => 'footwear', 'slug' => 'flip-flop'],
            ['name' => 'Magassarkú', 'name_en' => 'High Heels', 'parent_slug' => 'footwear', 'slug' => 'high-heels'],
            ['name' => 'Mokaszin', 'name_en' => 'Loafer', 'parent_slug' => 'footwear', 'slug' => 'loafer'],
            ['name' => 'Félcipő', 'name_en' => 'Dress Shoe', 'parent_slug' => 'footwear', 'slug' => 'dress-shoe'],
            ['name' => 'Edzőcipő', 'name_en' => 'Training Shoe', 'parent_slug' => 'footwear', 'slug' => 'training-shoe'],
            ['name' => 'Balerina cipő', 'name_en' => 'Ballet Flat', 'parent_slug' => 'footwear', 'slug' => 'ballet-flat'],
            ['name' => 'Espadrilles', 'name_en' => 'Espadrilles', 'parent_slug' => 'footwear', 'slug' => 'espadrilles'],
            ['name' => 'Tűsarkú', 'name_en' => 'Stiletto', 'parent_slug' => 'footwear', 'slug' => 'stiletto'],
            ['name' => 'Telitalpú', 'name_en' => 'Wedge', 'parent_slug' => 'footwear', 'slug' => 'wedge'],
            ['name' => 'Platform cipő', 'name_en' => 'Platform Shoe', 'parent_slug' => 'footwear', 'slug' => 'platform-shoe'],
            ['name' => 'Chelsea bakancs', 'name_en' => 'Chelsea Boot', 'parent_slug' => 'footwear', 'slug' => 'chelsea-boot'],
            ['name' => 'Hótaposó', 'name_en' => 'Snow Boot', 'parent_slug' => 'footwear', 'slug' => 'snow-boot'],

            ['name' => 'Öv', 'name_en' => 'Belt', 'parent_slug' => 'accessory', 'slug' => 'belt'],
            ['name' => 'Táska', 'name_en' => 'Bag', 'parent_slug' => 'accessory', 'slug' => 'bag'],
            ['name' => 'Hátizsák', 'name_en' => 'Backpack', 'parent_slug' => 'accessory', 'slug' => 'backpack'],
            ['name' => 'Kézitáska', 'name_en' => 'Handbag', 'parent_slug' => 'accessory', 'slug' => 'handbag'],
            ['name' => 'Pénztárca', 'name_en' => 'Wallet', 'parent_slug' => 'accessory', 'slug' => 'wallet'],
            ['name' => 'Ékszer', 'name_en' => 'Jewelry', 'parent_slug' => 'accessory', 'slug' => 'jewelry'],
            ['name' => 'Óra', 'name_en' => 'Watch', 'parent_slug' => 'accessory', 'slug' => 'watch'],
            ['name' => 'Sál', 'name_en' => 'Scarf', 'parent_slug' => 'accessory', 'slug' => 'scarf'],
            ['name' => 'Kendő', 'name_en' => 'Bandana', 'parent_slug' => 'accessory', 'slug' => 'bandana'],
            ['name' => 'Sapka', 'name_en' => 'Beanie', 'parent_slug' => 'accessory', 'slug' => 'beanie'],
            ['name' => 'Baseball sapka', 'name_en' => 'Cap', 'parent_slug' => 'accessory', 'slug' => 'cap'],
            ['name' => 'Kalap', 'name_en' => 'Hat', 'parent_slug' => 'accessory', 'slug' => 'hat'],
            ['name' => 'Kesztyű', 'name_en' => 'Glove', 'parent_slug' => 'accessory', 'slug' => 'glove'],
            ['name' => 'Napszemüveg', 'name_en' => 'Sunglasses', 'parent_slug' => 'accessory', 'slug' => 'sunglasses'],
            ['name' => 'Szemüveg', 'name_en' => 'Eyeglasses', 'parent_slug' => 'accessory', 'slug' => 'eyeglasses'],
            ['name' => 'Nyakkendő', 'name_en' => 'Tie', 'parent_slug' => 'accessory', 'slug' => 'tie'],
            ['name' => 'Csokornyakkendő', 'name_en' => 'Bow Tie', 'parent_slug' => 'accessory', 'slug' => 'bow-tie'],
            ['name' => 'Nyaklánc', 'name_en' => 'Necklace', 'parent_slug' => 'accessory', 'slug' => 'necklace'],
            ['name' => 'Karkötő', 'name_en' => 'Bracelet', 'parent_slug' => 'accessory', 'slug' => 'bracelet'],
            ['name' => 'Gyűrű', 'name_en' => 'Ring', 'parent_slug' => 'accessory', 'slug' => 'ring'],
            ['name' => 'Fülbevaló', 'name_en' => 'Earring', 'parent_slug' => 'accessory', 'slug' => 'earring'],
            ['name' => 'Díszzsebkendő', 'name_en' => 'Pocket Square', 'parent_slug' => 'accessory', 'slug' => 'pocket-square'],
            ['name' => 'Válltáska', 'name_en' => 'Shoulder Bag', 'parent_slug' => 'accessory', 'slug' => 'shoulder-bag'],
            ['name' => 'Oldaltáska', 'name_en' => 'Crossbody Bag', 'parent_slug' => 'accessory', 'slug' => 'crossbody-bag'],
            ['name' => 'Borítéktáska', 'name_en' => 'Clutch', 'parent_slug' => 'accessory', 'slug' => 'clutch'],
            ['name' => 'Övtáska', 'name_en' => 'Belt Bag / Fanny Pack', 'parent_slug' => 'accessory', 'slug' => 'belt-bag'],
            ['name' => 'Karszalag', 'name_en' => 'Armband', 'parent_slug' => 'accessory', 'slug' => 'armband'],
            ['name' => 'Hajpánt', 'name_en' => 'Headband', 'parent_slug' => 'accessory', 'slug' => 'headband'],
            ['name' => 'Mandzsettagomb', 'name_en' => 'Cufflinks', 'parent_slug' => 'accessory', 'slug' => 'cufflinks'],

            ['name' => 'Alsónemű', 'name_en' => 'Briefs', 'parent_slug' => 'underwear-loungewear', 'slug' => 'briefs'],
            ['name' => 'Boxeralsó', 'name_en' => 'Boxers', 'parent_slug' => 'underwear-loungewear', 'slug' => 'boxers'],
            ['name' => 'Melltartó', 'name_en' => 'Bra', 'parent_slug' => 'underwear-loungewear', 'slug' => 'bra'],
            ['name' => 'Sportmelltartó', 'name_en' => 'Sports Bra', 'parent_slug' => 'underwear-loungewear', 'slug' => 'sports-bra'],
            ['name' => 'Zokni', 'name_en' => 'Socks', 'parent_slug' => 'underwear-loungewear', 'slug' => 'socks'],
            ['name' => 'Harisnya', 'name_en' => 'Tights', 'parent_slug' => 'underwear-loungewear', 'slug' => 'tights'],
            ['name' => 'Pizsama', 'name_en' => 'Pajamas', 'parent_slug' => 'underwear-loungewear', 'slug' => 'pajamas'],
            ['name' => 'Hálóing', 'name_en' => 'Nightgown', 'parent_slug' => 'underwear-loungewear', 'slug' => 'nightgown'],
            ['name' => 'Köpeny', 'name_en' => 'Robe', 'parent_slug' => 'underwear-loungewear', 'slug' => 'robe'],
            ['name' => 'Atléta', 'name_en' => 'Undershirt / Tank', 'parent_slug' => 'underwear-loungewear', 'slug' => 'undershirt'],
            ['name' => 'Hálóköntös', 'name_en' => 'Dressing Gown', 'parent_slug' => 'underwear-loungewear', 'slug' => 'dressing-gown'],
            ['name' => 'Alapréteg', 'name_en' => 'Base Layer', 'parent_slug' => 'underwear-loungewear', 'slug' => 'base-layer'],
            ['name' => 'Termo aláöltözet', 'name_en' => 'Thermal Underwear', 'parent_slug' => 'underwear-loungewear', 'slug' => 'thermal-underwear'],

            ['name' => 'Bikini', 'name_en' => 'Bikini', 'parent_slug' => 'swimwear', 'slug' => 'bikini'],
            ['name' => 'Fürdőruha (egyberészes)', 'name_en' => 'Swimsuit', 'parent_slug' => 'swimwear', 'slug' => 'one-piece-swimsuit'],
            ['name' => 'Tankini', 'name_en' => 'Tankini', 'parent_slug' => 'swimwear', 'slug' => 'tankini'],
            ['name' => 'Fürdőnadrág', 'name_en' => 'Swim Trunks', 'parent_slug' => 'swimwear', 'slug' => 'swim-trunks'],
            ['name' => 'Fecske fürdőnadrág', 'name_en' => 'Swim Briefs', 'parent_slug' => 'swimwear', 'slug' => 'swim-briefs'],
            ['name' => 'Boardshorts', 'name_en' => 'Boardshorts', 'parent_slug' => 'swimwear', 'slug' => 'boardshorts'],
            ['name' => 'Strandruha', 'name_en' => 'Beach Cover-up', 'parent_slug' => 'swimwear', 'slug' => 'beach-cover-up'],

             ['name' => 'Melegítő szett', 'name_en' => 'Tracksuit', 'parent_slug' => 'sportswear', 'slug' => 'tracksuit'],
             ['name' => 'Sport póló', 'name_en' => 'Sports T-shirt', 'parent_slug' => 'sportswear', 'slug' => 'sports-t-shirt'],
             ['name' => 'Futó nadrág', 'name_en' => 'Running Shorts/Tights', 'parent_slug' => 'sportswear', 'slug' => 'running-bottom'],
             ['name' => 'Biciklis nadrág', 'name_en' => 'Cycling Shorts', 'parent_slug' => 'sportswear', 'slug' => 'cycling-shorts'],
             ['name' => 'Jóga nadrág', 'name_en' => 'Yoga Pants', 'parent_slug' => 'sportswear', 'slug' => 'yoga-pants'],
             ['name' => 'Sportdzseki', 'name_en' => 'Sports Jacket', 'parent_slug' => 'sportswear', 'slug' => 'sports-jacket'],

             ['name' => 'Munkásnadrág', 'name_en' => 'Work Trousers', 'parent_slug' => 'workwear', 'slug' => 'work-trousers'],
             ['name' => 'Munkaköpeny', 'name_en' => 'Work Coat / Lab Coat', 'parent_slug' => 'workwear', 'slug' => 'lab-coat'],
             ['name' => 'Kezeslábas', 'name_en' => 'Overalls / Coveralls', 'parent_slug' => 'workwear', 'slug' => 'overalls'],
             ['name' => 'Kötény', 'name_en' => 'Apron', 'parent_slug' => 'workwear', 'slug' => 'apron'],

        ];

        $subCategoriesToInsert = [];
        $missingParents = [];
        foreach ($subCategoriesData as $subData) {
            $parentSlug = $subData['parent_slug'] ?? null;
            if ($parentSlug && isset($mainCategorySlugToId[$parentSlug])) {
                $subCategoriesToInsert[] = [
                    'name' => $subData['name'],
                    'name_en' => $subData['name_en'],
                    'parent_id' => $mainCategorySlugToId[$parentSlug],
                    'slug' => $subData['slug'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            } else if ($parentSlug) {
                $missingParents[$parentSlug] = ($missingParents[$parentSlug] ?? 0) + 1;
                Log::warning("CategorySeeder: Parent slug '{$parentSlug}' not found for subcategory '{$subData['slug']}'.");
            } else {
                Log::error("CategorySeeder: Subcategory definition missing 'parent_slug'.", $subData);
            }
        }

        if (!empty($missingParents)) {
            $warnings = [];
            foreach ($missingParents as $slug => $count) {
                $warnings[] = "'{$slug}' ({$count} times)";
            }
            $this->command->warn('CategorySeeder: Could not find parent categories for slugs: ' . implode(', ', $warnings));
        }

        foreach (array_chunk($subCategoriesToInsert, 200) as $chunk) {
            DB::table('categories')->insert($chunk);
        }

        $this->command->info('Sub categories seeded successfully (' . count($subCategoriesToInsert) . ' entries).');
        $this->command->info('CategorySeeder finished.');
    }
}
