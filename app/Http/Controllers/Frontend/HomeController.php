<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Post;
use App\Services\SeoService;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(
        protected SeoService $seoService
    ) {}

    /**
     * Display the homepage.
     */
    public function index(): View
    {
        $products = Product::published()
            ->latest('published_at')
            ->take(8)
            ->get();

        $posts = Post::published()
            ->latest('published_at')
            ->take(4)
            ->get();

        $seo = $this->seoService->generatePageMeta([
            'title' => 'Trang chủ',
            'description' => 'Chào mừng bạn đến với website của chúng tôi.',
        ]);

        return view('frontend.home.index', compact('products', 'posts', 'seo'));
    }
}
