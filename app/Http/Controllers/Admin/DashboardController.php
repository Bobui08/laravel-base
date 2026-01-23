<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Post;
use App\Models\Category;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard.
     */
    public function index(): View
    {
        $stats = [
            'products' => [
                'total' => Product::count(),
                'published' => Product::published()->count(),
                'draft' => Product::draft()->count(),
            ],
            'posts' => [
                'total' => Post::count(),
                'published' => Post::published()->count(),
                'draft' => Post::draft()->count(),
            ],
            'categories' => [
                'total' => Category::count(),
                'active' => Category::active()->count(),
            ],
            'users' => [
                'total' => User::count(),
                'admins' => User::admins()->count(),
            ],
        ];

        $recentProducts = Product::latest()->take(5)->get();
        $recentPosts = Post::latest()->take(5)->get();

        return view('admin.dashboard.index', compact('stats', 'recentProducts', 'recentPosts'));
    }
}
