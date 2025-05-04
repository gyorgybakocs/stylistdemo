<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        DB::statement('TRUNCATE TABLE categories RESTART IDENTITY CASCADE;');
        Schema::enableForeignKeyConstraints();

        $mainCategoriesData = [
            ['name' => 'Felső', 'name_en' => 'Top', 'slug' => 'top'],
            ['name' => 'Alsó', 'name_en' => 'Bottom', 'slug' => 'bottom'],
            ['name' => 'Felsőruházat', 'name_en' => 'Outerwear', 'slug' => 'outerwear'],
            ['name' => 'Ruha & Öltöny', 'name_en' => 'Dress & Suit', 'slug' => 'dress-suit'],
            ['name' => 'Lábbeli', 'name_en' => 'Footwear', 'slug' => 'footwear'],
            ['name' => 'Kiegészítő', 'name_en' => 'Accessory', 'slug' => 'accessory'],
            ['name' => 'Fehérnemű & Otthoni', 'name_en' => 'Underwear & Loungewear', 'slug' => 'underwear-loungewear'],
            ['name' => 'Fürdőruha', 'name_en' => 'Swimwear', 'slug' => 'swimwear'],
        ];

        $mainCategorySlugToId = [];
        $now = now();
        foreach ($mainCategoriesData as $data) {
            $data['created_at'] = $now;
            $data['updated_at'] = $now;
            $data['parent_id'] = null;

            DB::table('categories')->insert($data);
        }

        $insertedMains = DB::table('categories')->whereNull('parent_id')->get();
        foreach ($insertedMains as $main) {
            $mainCategorySlugToId[$main->slug] = $main->id;
        }
        $this->command->info('Main categories seeded.');

        $subCategoriesData = [
            ['name' => 'Póló', 'name_en' => 'T-shirt', 'parent_slug' => 'top', 'slug' => 't-shirt'],
            ['name' => 'Ing', 'name_en' => 'Shirt', 'parent_slug' => 'top', 'slug' => 'shirt'],
            ['name' => 'Pulóver', 'name_en' => 'Sweater', 'parent_slug' => 'top', 'slug' => 'sweater'],
            ['name' => 'Kapucnis pulóver', 'name_en' => 'Hoodie', 'parent_slug' => 'top', 'slug' => 'hoodie'],
            ['name' => 'Top', 'name_en' => 'Top', 'parent_slug' => 'top', 'slug' => 'tank-top'],
            ['name' => 'Blúz', 'name_en' => 'Blouse', 'parent_slug' => 'top', 'slug' => 'blouse'],
            ['name' => 'Pólóing', 'name_en' => 'Polo Shirt', 'parent_slug' => 'top', 'slug' => 'polo-shirt'],

            ['name' => 'Farmer', 'name_en' => 'Jeans', 'parent_slug' => 'bottom', 'slug' => 'jeans'],
            ['name' => 'Nadrág', 'name_en' => 'Trousers', 'parent_slug' => 'bottom', 'slug' => 'trousers'],
            ['name' => 'Melegítőnadrág', 'name_en' => 'Joggers', 'parent_slug' => 'bottom', 'slug' => 'joggers'],
            ['name' => 'Rövidnadrág', 'name_en' => 'Shorts', 'parent_slug' => 'bottom', 'slug' => 'shorts'],
            ['name' => 'Szoknya', 'name_en' => 'Skirt', 'parent_slug' => 'bottom', 'slug' => 'skirt'],
            ['name' => 'Leggings', 'name_en' => 'Leggings', 'parent_slug' => 'bottom', 'slug' => 'leggings'],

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

            ['name' => 'Egyberuha', 'name_en' => 'Dress', 'parent_slug' => 'dress-suit', 'slug' => 'dress'],
            ['name' => 'Overál', 'name_en' => 'Jumpsuit', 'parent_slug' => 'dress-suit', 'slug' => 'jumpsuit'],
            ['name' => 'Playsuit', 'name_en' => 'Playsuit', 'parent_slug' => 'dress-suit', 'slug' => 'playsuit'],
            ['name' => 'Öltöny', 'name_en' => 'Suit', 'parent_slug' => 'dress-suit', 'slug' => 'suit'],
            ['name' => 'Zakó', 'name_en' => 'Suit Jacket', 'parent_slug' => 'dress-suit', 'slug' => 'suit-jacket'],
            ['name' => 'Öltönynadrág', 'name_en' => 'Suit Trousers', 'parent_slug' => 'dress-suit', 'slug' => 'suit-trousers'],

            ['name' => 'Cipő', 'name_en' => 'Shoe', 'parent_slug' => 'footwear', 'slug' => 'shoe'],
            ['name' => 'Sportcipő', 'name_en' => 'Sneaker', 'parent_slug' => 'footwear', 'slug' => 'sneaker'],
            ['name' => 'Bakancs', 'name_en' => 'Boot', 'parent_slug' => 'footwear', 'slug' => 'ankle-boot'],
            ['name' => 'Csizma', 'name_en' => 'Boot', 'parent_slug' => 'footwear', 'slug' => 'tall-boot'],
            ['name' => 'Szandál', 'name_en' => 'Sandal', 'parent_slug' => 'footwear', 'slug' => 'sandal'],
            ['name' => 'Papucs', 'name_en' => 'Slipper', 'parent_slug' => 'footwear', 'slug' => 'slipper'],
            ['name' => 'Flip-flop', 'name_en' => 'Flip-flop', 'parent_slug' => 'footwear', 'slug' => 'flip-flop'],
            ['name' => 'Magassarkú', 'name_en' => 'High Heels', 'parent_slug' => 'footwear', 'slug' => 'high-heels'],
            ['name' => 'Mokaszin', 'name_en' => 'Loafer', 'parent_slug' => 'footwear', 'slug' => 'loafer'],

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

            ['name' => 'Alsónemű', 'name_en' => 'Briefs', 'parent_slug' => 'underwear-loungewear', 'slug' => 'briefs'],
            ['name' => 'Boxeralsó', 'name_en' => 'Boxers', 'parent_slug' => 'underwear-loungewear', 'slug' => 'boxers'],
            ['name' => 'Melltartó', 'name_en' => 'Bra', 'parent_slug' => 'underwear-loungewear', 'slug' => 'bra'],
            ['name' => 'Sportmelltartó', 'name_en' => 'Sports Bra', 'parent_slug' => 'underwear-loungewear', 'slug' => 'sports-bra'],
            ['name' => 'Zokni', 'name_en' => 'Socks', 'parent_slug' => 'underwear-loungewear', 'slug' => 'socks'],
            ['name' => 'Harisnya', 'name_en' => 'Tights', 'parent_slug' => 'underwear-loungewear', 'slug' => 'tights'],
            ['name' => 'Pizsama', 'name_en' => 'Pajamas', 'parent_slug' => 'underwear-loungewear', 'slug' => 'pajamas'],
            ['name' => 'Hálóing', 'name_en' => 'Nightgown', 'parent_slug' => 'underwear-loungewear', 'slug' => 'nightgown'],
            ['name' => 'Köpeny', 'name_en' => 'Robe', 'parent_slug' => 'underwear-loungewear', 'slug' => 'robe'],

            ['name' => 'Bikini', 'name_en' => 'Bikini', 'parent_slug' => 'swimwear', 'slug' => 'bikini'],
            ['name' => 'Fürdőruha (egyberészes)', 'name_en' => 'Swimsuit', 'parent_slug' => 'swimwear', 'slug' => 'one-piece-swimsuit'],
            ['name' => 'Tankini', 'name_en' => 'Tankini', 'parent_slug' => 'swimwear', 'slug' => 'tankini'],
            ['name' => 'Fürdőnadrág', 'name_en' => 'Swim Trunks', 'parent_slug' => 'swimwear', 'slug' => 'swim-trunks'],
            ['name' => 'Fecske fürdőnadrág', 'name_en' => 'Swim Briefs', 'parent_slug' => 'swimwear', 'slug' => 'swim-briefs'],
            ['name' => 'Boardshorts', 'name_en' => 'Boardshorts', 'parent_slug' => 'swimwear', 'slug' => 'boardshorts'],
        ];

        $subCategoriesToInsert = [];
        $missingParents = [];
        foreach ($subCategoriesData as $subData) {
            $parentSlug = $subData['parent_slug'];
            if (isset($mainCategorySlugToId[$parentSlug])) {
                $subCategoriesToInsert[] = [
                    'name' => $subData['name'],
                    'name_en' => $subData['name_en'],
                    'parent_id' => $mainCategorySlugToId[$parentSlug],
                    'slug' => $subData['slug'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            } else {
                $missingParents[$parentSlug] = true;
            }
        }

        if (!empty($missingParents)) {
            $this->command->warn('CategorySeeder: Could not find parent categories for slugs: ' . implode(', ', array_keys($missingParents)));
        }

        DB::table('categories')->insert($subCategoriesToInsert);

        $this->command->info('Sub categories seeded successfully (' . count($subCategoriesToInsert) . ' entries).');
    }
}
