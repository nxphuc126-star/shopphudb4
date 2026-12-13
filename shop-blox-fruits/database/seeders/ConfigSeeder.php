<?php
/**
 * Copyright (c) 2025 FPT University
 *
 * @author    Phạm Hoàng Tuấn
 * @email     phamhoangtuanqn@gmail.com
 * @facebook  fb.com/phamhoangtuanqn
 */

namespace Database\Seeders;

use App\Models\Config;
use Illuminate\Database\Seeder;

class ConfigSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Define base values to avoid duplication
        $siteName = 'Blox Fruits Store';
        $siteDescription = 'Shop Blox Fruits chuyên tài khoản, trái ác quỷ và dịch vụ game. Giao dịch nhanh chóng, hỗ trợ tận tình.';
        $contactEmail = 'support@tuanori.vn';
        $contactPhone = '0812665001';

        $configs = [
            // General settings
            'site_name' => $siteName,
            'site_description' => $siteDescription,
            'site_keywords' => 'Blox Fruits, shop Blox Fruits, tài khoản Roblox, trái ác quỷ, game online',
            'site_logo' => 'https://placehold.co/420x120/111827/ffffff?text=BLOX+FRUITS+STORE',
            'site_logo_footer' => 'https://placehold.co/420x120/111827/ffffff?text=BLOX+FRUITS+STORE',
            'site_share_image' => 'https://placehold.co/1200x630/111827/ffffff?text=BLOX+FRUITS+STORE', // Ảnh hiển thị khi chia sẻ trên mạng xã hội
            'site_banner' => 'https://placehold.co/1600x500/172554/ffffff?text=BLOX+FRUITS',
            'site_favicon' => 'https://placehold.co/64x64/172554/ffffff?text=BF',

            'address' => 'TPHCM, Việt Nam', // Cập nhật địa chỉ mới
            'phone' => $contactPhone,
            'email' => $contactEmail,

            // Social media settings
            'facebook' => 'https://facebook.com/tuanori.vn',
            'zalo' => $contactPhone, // Reusing phone number for Zalo
            'youtube' => 'https://www.youtube.com/@htuanqn',
            'discord' => 'https://discord.gg/example',
            'telegram' => 'https://t.me/example',
            'tiktok' => 'https://tiktok.com/@example',
            'working_hours' => '8:00 - 22:00',
            'home_notification' => 'Chào mừng bạn đến với Shop Bán Acc Game của chúng tôi. Nạp ATM/Momo khuyến mãi 10%, Nạp thẻ cào nhận 100% giá trị thẻ nạp !!',
            'welcome_modal' => true, // Enable welcome modal by default

            // Email settings
            'mail_mailer' => 'smtp',
            'mail_host' => 'smtp.gmail.com',
            'mail_port' => '587',
            'mail_username' => '',
            'mail_password' => '',
            'mail_encryption' => 'tls',
            'mail_from_address' => $contactEmail, // Reusing contact email
            'mail_from_name' => $siteName, // Reusing site name

            'payment.card.active' => '1',
            'payment.card.partner_website' => 'thesieure.com',
            'payment.card.partner_id' => '',
            'payment.card.partner_key' => '',
            'payment.card.discount_percent' => '20',
            'payment.bank.active' => '1',
            'payment.momo.active' => '1',
            // Login social settings (stored as JSON)
            'login_social.google.active' => '0',
            'login_social.google.client_id' => '',
            'login_social.google.client_secret' => '',
            'login_social.google.redirect' => '',
            'login_social.facebook.active' => '0',
            'login_social.facebook.client_id' => '',
            'login_social.facebook.client_secret' => '',
            'login_social.facebook.redirect' => '',
        ];

        // Process and save the configs
        $this->saveConfigs(configs: $configs);
    }

    /**
     * Save configs recursively
     */
    private function saveConfigs($configs, $prefix = '')
    {
        foreach ($configs as $key => $value) {
            $fullKey = $prefix ? $prefix . '.' . $key : $key;

            if (is_array($value)) {
                // If value is an array, process it recursively
                $this->saveConfigs($value, $fullKey);
            } else {
                // Save the config value
                Config::updateOrCreate(
                    ['key' => $fullKey],
                    ['value' => $value]
                );
            }
        }
    }
}
