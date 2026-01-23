<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Services\SeoService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PostController extends Controller
{
    public function __construct(
        protected SeoService $seoService
    ) {}

    /**
     * Display a listing of posts.
     */
    public function index(Request $request): View
    {
        $query = Post::published();

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('excerpt', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%");
            });
        }

        $posts = $query->latest('published_at')->paginate(10)->withQueryString();

        $seo = $this->seoService->generatePageMeta([
            'title' => 'Bài viết',
            'description' => 'Danh sách bài viết mới nhất.',
        ]);

        return view('frontend.posts.index', compact('posts', 'seo'));
    }

    /**
     * Display the specified post.
     */
    public function show(Post $post): View
    {
        // Only show published posts
        if (!$post->isPublished()) {
            abort(404);
        }

        // Related posts
        $relatedPosts = Post::published()
            ->where('id', '!=', $post->id)
            ->latest('published_at')
            ->take(4)
            ->get();

        $seo = $this->seoService->generateMeta($post);
        $structuredData = $this->seoService->buildArticleStructuredData($post);

        return view('frontend.posts.show', compact('post', 'relatedPosts', 'seo', 'structuredData'));
    }
}
