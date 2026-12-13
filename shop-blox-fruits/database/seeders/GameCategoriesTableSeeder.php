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

class GameCategoriesTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('game_categories')->insert([
            [
                'name' => 'ACC BLOX FRUITS SEA 1',
                'slug' => Str::slug('ACC BLOX FRUITS SEA 1'),
                'thumbnail' => 'https://placehold.co/640x420/172554/ffffff?text=BLOX+FRUITS+SEA+1',
                'description' => 'Tài khoản Blox Fruits đang ở Sea 1, nhiều mức giá để lựa chọn.',
                'active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'ACC BLOX FRUITS SEA 2',
                'slug' => Str::slug('ACC BLOX FRUITS SEA 2'),
                'thumbnail' => 'https://placehold.co/640x420/1e3a8a/ffffff?text=BLOX+FRUITS+SEA+2',
                'description' => 'Tài khoản Blox Fruits Sea 2 với nhiều chỉ số và vật phẩm.',
                'active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'ACC BLOX FRUITS SEA 3',
                'slug' => Str::slug('ACC BLOX FRUITS SEA 3'),
                'thumbnail' => 'https://placehold.co/640x420/312e81/ffffff?text=BLOX+FRUITS+SEA+3',
                'description' => 'Tài khoản Blox Fruits Sea 3, phù hợp người chơi lâu năm.',
                'active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'ACC TRÁI ÁC QUỶ HIẾM',
                'slug' => Str::slug('ACC TRÁI ÁC QUỶ HIẾM'),
                'thumbnail' => 'https://placehold.co/640x420/581c87/ffffff?text=RARE+FRUITS',
                'description' => 'Tài khoản sở hữu trái ác quỷ và vật phẩm đáng chú ý.',
                'active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'ACC LEVEL MAX',
                'slug' => Str::slug('ACC LEVEL MAX'),
                'thumbnail' => 'https://placehold.co/640x420/0f766e/ffffff?text=LEVEL+MAX',
                'description' => 'Tài khoản cấp độ cao, có thể kèm nhiều trang bị và chỉ số.',
                'active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
