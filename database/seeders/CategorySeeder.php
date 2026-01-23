<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Điện thoại', 'slug' => 'dien-thoai', 'status' => 'active'],
            ['name' => 'Laptop', 'slug' => 'laptop', 'status' => 'active'],
            ['name' => 'Máy tính bảng', 'slug' => 'may-tinh-bang', 'status' => 'active'],
            ['name' => 'Phụ kiện', 'slug' => 'phu-kien', 'status' => 'active'],
            ['name' => 'Đồng hồ', 'slug' => 'dong-ho', 'status' => 'inactive'],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(['slug' => $category['slug']], $category);
        }
    }
}
