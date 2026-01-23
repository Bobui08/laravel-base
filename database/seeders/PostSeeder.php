<?php

namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $posts = [
            [
                'title' => 'Hướng dẫn chọn mua điện thoại năm 2024',
                'slug' => 'huong-dan-chon-mua-dien-thoai-nam-2024',
                'excerpt' => 'Những tiêu chí quan trọng khi chọn mua smartphone trong năm nay.',
                'content' => '<p>Khi chọn mua điện thoại, bạn cần quan tâm đến các yếu tố: hiệu năng, camera, pin và màn hình...</p>',
                'status' => 'published',
                'published_at' => now(),
            ],
            [
                'title' => 'So sánh iPhone 15 và Samsung S24',
                'slug' => 'so-sanh-iphone-15-va-samsung-s24',
                'excerpt' => 'Đâu là sự lựa chọn phù hợp với bạn?',
                'content' => '<p>iPhone 15 và Samsung S24 là hai flagship hàng đầu trong năm nay...</p>',
                'status' => 'published',
                'published_at' => now()->subDays(3),
            ],
            [
                'title' => 'Top 5 laptop đáng mua nhất',
                'slug' => 'top-5-laptop-dang-mua-nhat',
                'excerpt' => 'Danh sách laptop có hiệu năng và giá cả tốt nhất.',
                'content' => '<p>Dưới đây là danh sách 5 laptop được đánh giá cao nhất...</p>',
                'status' => 'draft',
            ],
        ];

        foreach ($posts as $post) {
            Post::updateOrCreate(['slug' => $post['slug']], $post);
        }
    }
}
