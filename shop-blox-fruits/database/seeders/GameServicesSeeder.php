<?php
/**
 * Copyright (c) 2025 FPT University
 *
 * @author    Phạm Hoàng Tuấn
 * @email     phamhoangtuanqn@gmail.com
 * @facebook  fb.com/phamhoangtuanqn
 */

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class GameServicesSeeder extends Seeder
{
    public function run()
    {
        DB::table('game_services')->insert([
            [
                'name' => 'CÀY LEVEL BLOX FRUITS',
                'slug' => Str::slug('CÀY LEVEL BLOX FRUITS'),
                'thumbnail' => 'https://placehold.co/640x420/172554/ffffff?text=LEVELING',
                'description' => 'Hỗ trợ cày cấp Blox Fruits theo yêu cầu.',
                'type' => 'leveling',
                'active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'CÀY MASTERY',
                'slug' => Str::slug('CÀY MASTERY'),
                'thumbnail' => 'https://placehold.co/640x420/1e3a8a/ffffff?text=MASTERY',
                'description' => 'Hỗ trợ nâng mastery cho trái, kiếm và phong cách chiến đấu.',
                'type' => 'leveling',
                'active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'CÀY FRAGMENTS',
                'slug' => Str::slug('CÀY FRAGMENTS'),
                'thumbnail' => 'https://placehold.co/640x420/312e81/ffffff?text=FRAGMENTS',
                'description' => 'Hỗ trợ kiếm Fragments trong Blox Fruits.',
                'type' => 'leveling',
                'active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'AWAKEN TRÁI',
                'slug' => Str::slug('AWAKEN TRÁI'),
                'thumbnail' => 'https://placehold.co/640x420/581c87/ffffff?text=AWAKENING',
                'description' => 'Hỗ trợ thức tỉnh kỹ năng trái ác quỷ theo yêu cầu.',
                'type' => 'leveling',
                'active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
        ]);
    }
}