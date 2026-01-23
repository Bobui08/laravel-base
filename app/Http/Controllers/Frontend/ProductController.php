<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Services\SeoService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(
        protected SeoService $seoService
    ) {}

    /**
     * Display a listing of products.
     */
    public function index(Request $request): View
    {
        $query = Product::published()->with('category');

        // Filter by category
        if ($request->filled('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Sort
        $sort = $request->get('sort', 'latest');
        switch ($sort) {
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            case 'name':
                $query->orderBy('name', 'asc');
                break;
            default:
                $query->latest('published_at');
        }

        $products = $query->paginate(12)->withQueryString();
        $categories = Category::active()->get();

        $seo = $this->seoService->generatePageMeta([
            'title' => 'Sản phẩm',
            'description' => 'Danh sách sản phẩm của chúng tôi.',
        ]);

        return view('frontend.products.index', compact('products', 'categories', 'seo'));
    }

    /**
     * Display the specified product.
     */
    public function show(Product $product): View
    {
        // Only show published products
        if (!$product->isPublished()) {
            abort(404);
        }

        $product->load('category');

        // Related products
        $relatedProducts = Product::published()
            ->where('id', '!=', $product->id)
            ->when($product->category_id, function ($query) use ($product) {
                $query->where('category_id', $product->category_id);
            })
            ->take(4)
            ->get();

        $seo = $this->seoService->generateMeta($product);
        $structuredData = $this->seoService->buildProductStructuredData($product);

        return view('frontend.products.show', compact('product', 'relatedProducts', 'seo', 'structuredData'));
    }
}
