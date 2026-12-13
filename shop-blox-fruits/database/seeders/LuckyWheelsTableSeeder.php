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
use App\Models\LuckyWheel;
use Illuminate\Support\Str;

class LuckyWheelsTableSeeder extends Seeder
{
    public function run(): void
    {
        LuckyWheel::insert([
            [
                'name' => 'Vòng Quay Beli',
                'slug' => Str::slug('Vòng Quay Beli'),
                'thumbnail' => 'https://placehold.co/640x420/172554/ffffff?text=BELI+WHEEL',
                'wheel_image' => 'https://placehold.co/640x640/172554/ffffff?text=BELI',
                'description' => 'Bạn có thể tham gia vòng quay để có cơ hội nhận được Beli hoặc Fragments. Mỗi lần bạn quay sẽ tốn 10,000 VNĐ, và đây là một cơ hội tuyệt vời để thử vận may của mình. Hãy tham gia ngay để không bỏ lỡ những phần thưởng hấp dẫn đang chờ đón bạn.',
                'rules' => '<p>Quay để nhận Beli hoặc Fragments. Mỗi lần quay tốn 10,000 VNĐ.</p>',
                'active' => true,
                'price_per_spin' => 10000,
                'config' => json_encode([
                    ['type' => 'gold', 'content' => 'Trúng 1 tỷ Beli', 'amount' => 1000000000, 'probability' => 10],
                    ['type' => 'gold', 'content' => 'Trúng 50 triệu Beli', 'amount' => 50000000, 'probability' => 15],
                    ['type' => 'gold', 'content' => 'Trúng 75 triệu Beli', 'amount' => 75000000, 'probability' => 20],
                    ['type' => 'gold', 'content' => 'Trúng 100 triệu Beli', 'amount' => 100000000, 'probability' => 25],
                    ['type' => 'gold', 'content' => 'Trúng 130 triệu Beli', 'amount' => 130000000, 'probability' => 10],
                    ['type' => 'gold', 'content' => 'Trúng 200 triệu Beli', 'amount' => 200000000, 'probability' => 5],
                    ['type' => 'gold', 'content' => 'Trúng 250 triệu Beli', 'amount' => 250000000, 'probability' => 5],
                    ['type' => 'gold', 'content' => 'Trúng 500 triệu Beli', 'amount' => 500000000, 'probability' => 10],
                ]),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Vòng Quay Fragments',
                'slug' => Str::slug('Vòng Quay Fragments'),
                'thumbnail' => 'https://placehold.co/640x420/312e81/ffffff?text=FRAGMENTS+WHEEL',
                'wheel_image' => 'https://placehold.co/640x640/312e81/ffffff?text=FRAGMENTS',
                'description' => 'Quay để nhận Beli hoặc Fragments. Mỗi lần quay sẽ tốn 10,000 VNĐ. Hãy tham gia để có cơ hội nhận được những phần thưởng giá trị từ vòng quay này. Mỗi lượt quay sẽ mang đến cho bạn những trải nghiệm thú vị và cơ hội trúng thưởng hấp dẫn.',

                'rules' => '<p>Quay để nhận Beli hoặc Fragments. Mỗi lần quay tốn 10,000 VNĐ.</p>',
                'active' => true,
                'price_per_spin' => 10000,
                'config' => json_encode([
                    ['type' => 'gem', 'content' => 'Trúng 5000 Fragments', 'amount' => 5000, 'probability' => 10],
                    ['type' => 'gem', 'content' => 'Trúng 50 Fragments', 'amount' => 50, 'probability' => 15],
                    ['type' => 'gem', 'content' => 'Trúng 100 Fragments', 'amount' => 100, 'probability' => 20],
                    ['type' => 'gem', 'content' => 'Trúng 150 Fragments', 'amount' => 150, 'probability' => 25],
                    ['type' => 'gem', 'content' => 'Trúng 200 Fragments', 'amount' => 200, 'probability' => 10],
                    ['type' => 'gem', 'content' => 'Trúng 300 Fragments', 'amount' => 300, 'probability' => 10],
                    ['type' => 'gem', 'content' => 'Trúng 500 Fragments', 'amount' => 500, 'probability' => 5],
                    ['type' => 'gem', 'content' => 'Trúng 1000 Fragments', 'amount' => 1000, 'probability' => 5],
                ]),
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}