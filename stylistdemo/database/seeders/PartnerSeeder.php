<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Partner;

class PartnerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Partner::truncate();

        $partners = [
            ['name' => 'About You', 'website' => 'https://www.aboutyou.hu/'],
            ['name' => 'Zalando', 'website' => 'https://www.zalando.hu/'],
        ];

        $now = now();
        $partnersWithTimestamps = array_map(function ($partner) use ($now) {
            $partner['created_at'] = $now;
            $partner['updated_at'] = $now;
            return $partner;
        }, $partners);

        Partner::insert($partnersWithTimestamps);

        $this->command->info('Partners seeded successfully (' . count($partners) . ' entries).');
    }
}
