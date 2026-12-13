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
use App\Models\RandomCategory;
use Illuminate\Support\Str;

class RandomCategoriesTableSeeder extends Seeder
{
    public function run(): void
    {
        // Tạo 1 danh mục cố định
        RandomCategory::insert([
            [
                'name' => 'ACC RANDOM BLOX FRUITS',
                'slug' => Str::slug('ACC RANDOM BLOX FRUITS'),
                'thumbnail' => 'https://placehold.co/640x420/172554/ffffff?text=RANDOM+BLOX+FRUITS',
                'description' => 'Tài khoản Blox Fruits ngẫu nhiên với thông tin được công bố theo từng sản phẩm.',
                'active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}