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

class GameAccountSeeder extends Seeder
{
    public function run()
    {
        DB::table('game_accounts')->insert([
            [
                'game_category_id' => 1,
                'account_name' => 'player1',
                'password' => '123456',
                'price' => 100000,
                'status' => 'available',
                'server' => 1,
                'registration_type' => 'virtual',
                'earring' => true,
                'planet' => 'earth',
                'buyer_id' => null,
                'note' => 'Tài khoản Blox Fruits VIP',
                'thumb' => 'https://placehold.co/800x600/172554/ffffff?text=BLOX+FRUITS+ACCOUNT',
                'images' => json_encode([
                    "https://placehold.co/800x600/172554/ffffff?text=BLOX+FRUITS+ACCOUNT",
                    "https://placehold.co/800x600/172554/ffffff?text=BLOX+FRUITS+ACCOUNT",
                    "https://placehold.co/800x600/172554/ffffff?text=BLOX+FRUITS+ACCOUNT",
                    "https://placehold.co/800x600/172554/ffffff?text=BLOX+FRUITS+ACCOUNT",
                    "https://placehold.co/800x600/172554/ffffff?text=BLOX+FRUITS+ACCOUNT"
                ]),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'game_category_id' => 1,
                'account_name' => 'player2',
                'password' => '123456',
                'price' => 150000,
                'status' => 'sold',
                'server' => 2,
                'registration_type' => 'real',
                'earring' => true,
                'planet' => 'namek',
                'buyer_id' => 3,
                'note' => 'Tài khoản mẫu đã bán',
                'thumb' => 'https://placehold.co/800x600/172554/ffffff?text=BLOX+FRUITS+ACCOUNT',
                'images' => json_encode([
                    "https://placehold.co/800x600/172554/ffffff?text=BLOX+FRUITS+ACCOUNT",
                    "https://placehold.co/800x600/172554/ffffff?text=BLOX+FRUITS+ACCOUNT",
                    "https://placehold.co/800x600/172554/ffffff?text=BLOX+FRUITS+ACCOUNT",
                    "https://placehold.co/800x600/172554/ffffff?text=BLOX+FRUITS+ACCOUNT",
                    "https://placehold.co/800x600/172554/ffffff?text=BLOX+FRUITS+ACCOUNT"
                ]),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'game_category_id' => 1,
                'account_name' => 'player3',
                'password' => '123456',
                'price' => 200000,
                'status' => 'available',
                'server' => 3,
                'registration_type' => 'virtual',
                'earring' => true,
                'planet' => 'xayda',
                'buyer_id' => null,
                'note' => 'Tài khoản Blox Fruits mới',
                'thumb' => 'https://placehold.co/800x600/172554/ffffff?text=BLOX+FRUITS+ACCOUNT',
                'images' => json_encode([
                    "https://placehold.co/800x600/172554/ffffff?text=BLOX+FRUITS+ACCOUNT",
                    "https://placehold.co/800x600/172554/ffffff?text=BLOX+FRUITS+ACCOUNT",
                    "https://placehold.co/800x600/172554/ffffff?text=BLOX+FRUITS+ACCOUNT",
                    "https://placehold.co/800x600/172554/ffffff?text=BLOX+FRUITS+ACCOUNT",
                    "https://placehold.co/800x600/172554/ffffff?text=BLOX+FRUITS+ACCOUNT"
                ]),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'game_category_id' => 1,
                'account_name' => 'player4',
                'password' => '123456',
                'price' => 50000,
                'status' => 'sold',
                'server' => 4,
                'registration_type' => 'real',
                'earring' => true,
                'planet' => 'earth',
                'buyer_id' => 2,
                'note' => 'Tài khoản Sea 1',
                'thumb' => 'https://placehold.co/800x600/172554/ffffff?text=BLOX+FRUITS+ACCOUNT',
                'images' => json_encode([
                    "https://placehold.co/800x600/172554/ffffff?text=BLOX+FRUITS+ACCOUNT",
                    "https://placehold.co/800x600/172554/ffffff?text=BLOX+FRUITS+ACCOUNT",
                    "https://placehold.co/800x600/172554/ffffff?text=BLOX+FRUITS+ACCOUNT",
                    "https://placehold.co/800x600/172554/ffffff?text=BLOX+FRUITS+ACCOUNT",
                    "https://placehold.co/800x600/172554/ffffff?text=BLOX+FRUITS+ACCOUNT"
                ]),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'game_category_id' => 1,
                'account_name' => 'player5',
                'password' => '123456',
                'price' => 120000,
                'status' => 'available',
                'server' => 5,
                'registration_type' => 'virtual',
                'earring' => true,
                'planet' => 'namek',
                'buyer_id' => null,
                'note' => 'Tài khoản Blox Fruits có chỉ số tốt',
                'thumb' => 'https://placehold.co/800x600/172554/ffffff?text=BLOX+FRUITS+ACCOUNT',
                'images' => json_encode([
                    "https://placehold.co/800x600/172554/ffffff?text=BLOX+FRUITS+ACCOUNT",
                    "https://placehold.co/800x600/172554/ffffff?text=BLOX+FRUITS+ACCOUNT",
                    "https://placehold.co/800x600/172554/ffffff?text=BLOX+FRUITS+ACCOUNT",
                    "https://placehold.co/800x600/172554/ffffff?text=BLOX+FRUITS+ACCOUNT",
                    "https://placehold.co/800x600/172554/ffffff?text=BLOX+FRUITS+ACCOUNT"
                ]),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
