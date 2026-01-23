<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // General
            ['key' => 'site_name', 'value' => 'Laravel Store', 'group' => 'general'],
            ['key' => 'site_description', 'value' => 'Cửa hàng trực tuyến với các sản phẩm công nghệ hàng đầu', 'group' => 'general'],
            ['key' => 'contact_email', 'value' => 'contact@example.com', 'group' => 'general'],
            ['key' => 'contact_phone', 'value' => '1900 1234', 'group' => 'general'],
            ['key' => 'contact_address', 'value' => '123 Đường ABC, Quận 1, TP.HCM', 'group' => 'general'],
            
            // SEO
            ['key' => 'seo_title', 'value' => 'Laravel Store - Mua sắm công nghệ', 'group' => 'seo'],
            ['key' => 'seo_description', 'value' => 'Cửa hàng bán các sản phẩm công nghệ chính hãng, giá tốt', 'group' => 'seo'],
            ['key' => 'seo_keywords', 'value' => 'điện thoại, laptop, máy tính bảng, phụ kiện', 'group' => 'seo'],
            
            // Social
            ['key' => 'facebook_url', 'value' => 'https://facebook.com/laravelstore', 'group' => 'social'],
            ['key' => 'twitter_url', 'value' => '', 'group' => 'social'],
            ['key' => 'instagram_url', 'value' => '', 'group' => 'social'],
            ['key' => 'youtube_url', 'value' => '', 'group' => 'social'],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }
    }
}
