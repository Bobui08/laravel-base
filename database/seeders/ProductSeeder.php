<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::all();
        
        if ($categories->isEmpty()) {
            $this->call(CategorySeeder::class);
            $categories = Category::all();
        }

        $products = [
            [
                'name' => 'iPhone 15 Pro Max',
                'slug' => 'iphone-15-pro-max',
                'price' => 34990000,
                'description' => '<p>iPhone 15 Pro Max với chip A17 Pro mạnh mẽ, camera 48MP chất lượng cao.</p>',
                'status' => 'published',
                'seo_title' => 'iPhone 15 Pro Max - Điện thoại cao cấp',
                'seo_description' => 'Mua iPhone 15 Pro Max chính hãng, giá tốt nhất',
            ],
            [
                'name' => 'Samsung Galaxy S24 Ultra',
                'slug' => 'samsung-galaxy-s24-ultra',
                'price' => 33990000,
                'description' => '<p>Samsung Galaxy S24 Ultra với AI tích hợp, camera 200MP.</p>',
                'status' => 'published',
            ],
            [
                'name' => 'MacBook Pro 14 M3',
                'slug' => 'macbook-pro-14-m3',
                'price' => 49990000,
                'description' => '<p>MacBook Pro 14 inch với chip M3, hiệu năng vượt trội.</p>',
                'status' => 'published',
            ],
            [
                'name' => 'iPad Pro 12.9 M2',
                'slug' => 'ipad-pro-12-9-m2',
                'price' => 32990000,
                'description' => '<p>iPad Pro với màn hình Liquid Retina XDR.</p>',
                'status' => 'published',
            ],
            [
                'name' => 'AirPods Pro 2',
                'slug' => 'airpods-pro-2',
                'price' => 6490000,
                'description' => '<p>Tai nghe không dây với chống ồn chủ động.</p>',
                'status' => 'published',
            ],
        ];

        foreach ($products as $index => $product) {
            Product::updateOrCreate(
                ['slug' => $product['slug']],
                array_merge($product, [
                    'category_id' => $categories[$index % $categories->count()]->id,
                ])
            );
        }
    }
}
