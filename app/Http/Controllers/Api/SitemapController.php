<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Post;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    /**
     * Generate main sitemap.xml
     */
    public function index(): Response
    {
        $sitemaps = [
            url('/sitemap-products.xml'),
            url('/sitemap-posts.xml'),
            url('/sitemap-categories.xml'),
        ];

        $content = '<?xml version="1.0" encoding="UTF-8"?>' . PHP_EOL;
        $content .= '<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . PHP_EOL;
        
        foreach ($sitemaps as $sitemap) {
            $content .= '  <sitemap>' . PHP_EOL;
            $content .= '    <loc>' . $sitemap . '</loc>' . PHP_EOL;
            $content .= '    <lastmod>' . now()->toDateString() . '</lastmod>' . PHP_EOL;
            $content .= '  </sitemap>' . PHP_EOL;
        }
        
        $content .= '</sitemapindex>';

        return response($content, 200)
            ->header('Content-Type', 'application/xml');
    }

    /**
     * Generate products sitemap
     */
    public function products(): Response
    {
        $products = Product::published()
            ->select('slug', 'updated_at')
            ->latest('updated_at')
            ->get();

        $content = $this->generateSitemapXml($products, function ($product) {
            return [
                'loc' => route('products.show', $product->slug),
                'lastmod' => $product->updated_at->toDateString(),
                'changefreq' => 'weekly',
                'priority' => '0.8',
            ];
        });

        return response($content, 200)
            ->header('Content-Type', 'application/xml');
    }

    /**
     * Generate posts sitemap
     */
    public function posts(): Response
    {
        $posts = Post::published()
            ->select('slug', 'updated_at')
            ->latest('updated_at')
            ->get();

        $content = $this->generateSitemapXml($posts, function ($post) {
            return [
                'loc' => route('posts.show', $post->slug),
                'lastmod' => $post->updated_at->toDateString(),
                'changefreq' => 'weekly',
                'priority' => '0.7',
            ];
        });

        return response($content, 200)
            ->header('Content-Type', 'application/xml');
    }

    /**
     * Generate categories sitemap
     */
    public function categories(): Response
    {
        $categories = Category::active()
            ->select('slug', 'updated_at')
            ->latest('updated_at')
            ->get();

        $content = $this->generateSitemapXml($categories, function ($category) {
            return [
                'loc' => url('/products?category=' . $category->slug),
                'lastmod' => $category->updated_at->toDateString(),
                'changefreq' => 'weekly',
                'priority' => '0.6',
            ];
        });

        return response($content, 200)
            ->header('Content-Type', 'application/xml');
    }

    /**
     * Generate robots.txt
     */
    public function robots(): Response
    {
        $content = "User-agent: *\n";
        $content .= "Allow: /\n";
        $content .= "Disallow: /admin/\n";
        $content .= "Disallow: /api/\n";
        $content .= "\n";
        $content .= "Sitemap: " . url('/sitemap.xml') . "\n";

        return response($content, 200)
            ->header('Content-Type', 'text/plain');
    }

    /**
     * Helper to generate sitemap XML
     */
    protected function generateSitemapXml($items, callable $callback): string
    {
        $content = '<?xml version="1.0" encoding="UTF-8"?>' . PHP_EOL;
        $content .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . PHP_EOL;

        foreach ($items as $item) {
            $data = $callback($item);
            
            $content .= '  <url>' . PHP_EOL;
            $content .= '    <loc>' . htmlspecialchars($data['loc']) . '</loc>' . PHP_EOL;
            $content .= '    <lastmod>' . $data['lastmod'] . '</lastmod>' . PHP_EOL;
            $content .= '    <changefreq>' . $data['changefreq'] . '</changefreq>' . PHP_EOL;
            $content .= '    <priority>' . $data['priority'] . '</priority>' . PHP_EOL;
            $content .= '  </url>' . PHP_EOL;
        }

        $content .= '</urlset>';

        return $content;
    }

    /**
     * API endpoint for sitemap products data
     */
    public function apiProducts(): \Illuminate\Http\JsonResponse
    {
        $products = Product::published()
            ->select('id', 'slug', 'name', 'updated_at')
            ->latest('updated_at')
            ->get()
            ->map(function ($product) {
                return [
                    'loc' => route('products.show', $product->slug),
                    'lastmod' => $product->updated_at->toIso8601String(),
                    'name' => $product->name,
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $products,
        ]);
    }

    /**
     * API endpoint for sitemap categories data
     */
    public function apiCategories(): \Illuminate\Http\JsonResponse
    {
        $categories = Category::active()
            ->select('id', 'slug', 'name', 'updated_at')
            ->latest('updated_at')
            ->get()
            ->map(function ($category) {
                return [
                    'loc' => url('/products?category=' . $category->slug),
                    'lastmod' => $category->updated_at->toIso8601String(),
                    'name' => $category->name,
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $categories,
        ]);
    }

    /**
     * API endpoint for sitemap posts data
     */
    public function apiPosts(): \Illuminate\Http\JsonResponse
    {
        $posts = Post::published()
            ->select('id', 'slug', 'title', 'updated_at')
            ->latest('updated_at')
            ->get()
            ->map(function ($post) {
                return [
                    'loc' => route('posts.show', $post->slug),
                    'lastmod' => $post->updated_at->toIso8601String(),
                    'title' => $post->title,
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $posts,
        ]);
    }
}
