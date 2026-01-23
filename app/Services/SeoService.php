<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class SeoService
{
    protected string $siteName;
    protected string $separator = ' | ';

    public function __construct()
    {
        $this->siteName = config('app.name', 'Laravel');
    }

    /**
     * Generate meta tags for a model
     */
    public function generateMeta(Model $model, array $overrides = []): array
    {
        $meta = [
            'title' => $this->generateTitle($model, $overrides['title'] ?? null),
            'description' => $this->generateDescription($model, $overrides['description'] ?? null),
            'keywords' => $this->generateKeywords($model, $overrides['keywords'] ?? null),
            'canonical' => $this->generateCanonical($model, $overrides['canonical'] ?? null),
            'og' => $this->generateOpenGraph($model, $overrides),
            'twitter' => $this->generateTwitterCard($model, $overrides),
        ];

        return $meta;
    }

    /**
     * Generate page meta (without model)
     */
    public function generatePageMeta(array $data): array
    {
        return [
            'title' => ($data['title'] ?? $this->siteName) . $this->separator . $this->siteName,
            'description' => $data['description'] ?? '',
            'keywords' => $data['keywords'] ?? '',
            'canonical' => $data['canonical'] ?? url()->current(),
            'og' => [
                'title' => $data['title'] ?? $this->siteName,
                'description' => $data['description'] ?? '',
                'image' => $data['image'] ?? asset('images/og-default.jpg'),
                'url' => $data['canonical'] ?? url()->current(),
                'type' => $data['type'] ?? 'website',
                'site_name' => $this->siteName,
            ],
            'twitter' => [
                'card' => 'summary_large_image',
                'title' => $data['title'] ?? $this->siteName,
                'description' => $data['description'] ?? '',
                'image' => $data['image'] ?? asset('images/og-default.jpg'),
            ],
        ];
    }

    /**
     * Generate title
     */
    protected function generateTitle(Model $model, ?string $override = null): string
    {
        if ($override) {
            return $override . $this->separator . $this->siteName;
        }

        $title = $model->seo_title
            ?? $model->title
            ?? $model->name
            ?? $this->siteName;

        return $title . $this->separator . $this->siteName;
    }

    /**
     * Generate description
     */
    protected function generateDescription(Model $model, ?string $override = null): string
    {
        if ($override) {
            return Str::limit(strip_tags($override), 160);
        }

        $description = $model->seo_description
            ?? $model->excerpt
            ?? $model->description
            ?? '';

        return Str::limit(strip_tags($description), 160);
    }

    /**
     * Generate keywords
     */
    protected function generateKeywords(Model $model, ?string $override = null): string
    {
        if ($override) {
            return $override;
        }

        return $model->seo_keywords ?? '';
    }

    /**
     * Generate canonical URL
     */
    protected function generateCanonical(Model $model, ?string $override = null): string
    {
        if ($override) {
            return $override;
        }

        return url()->current();
    }

    /**
     * Generate Open Graph tags
     */
    protected function generateOpenGraph(Model $model, array $overrides = []): array
    {
        $image = $overrides['image'] ?? null;

        if (!$image && property_exists($model, 'thumbnail_path') && $model->thumbnail_path) {
            $image = asset('storage/' . $model->thumbnail_path);
        }

        return [
            'title' => $overrides['title'] ?? $model->seo_title ?? $model->title ?? $model->name ?? '',
            'description' => $this->generateDescription($model, $overrides['description'] ?? null),
            'image' => $image ?? asset('images/og-default.jpg'),
            'url' => $this->generateCanonical($model, $overrides['canonical'] ?? null),
            'type' => $overrides['type'] ?? 'article',
            'site_name' => $this->siteName,
        ];
    }

    /**
     * Generate Twitter Card tags
     */
    protected function generateTwitterCard(Model $model, array $overrides = []): array
    {
        $image = $overrides['image'] ?? null;

        if (!$image && property_exists($model, 'thumbnail_path') && $model->thumbnail_path) {
            $image = asset('storage/' . $model->thumbnail_path);
        }

        return [
            'card' => 'summary_large_image',
            'title' => $overrides['title'] ?? $model->seo_title ?? $model->title ?? $model->name ?? '',
            'description' => $this->generateDescription($model, $overrides['description'] ?? null),
            'image' => $image ?? asset('images/og-default.jpg'),
        ];
    }

    /**
     * Build structured data (JSON-LD)
     */
    public function buildStructuredData(string $type, array $data): array
    {
        $baseData = [
            '@context' => 'https://schema.org',
            '@type' => $type,
        ];

        return array_merge($baseData, $data);
    }

    /**
     * Build product structured data
     */
    public function buildProductStructuredData(Model $product): array
    {
        return $this->buildStructuredData('Product', [
            'name' => $product->name,
            'description' => strip_tags($product->description ?? ''),
            'image' => $product->thumbnail_path ? asset('storage/' . $product->thumbnail_path) : null,
            'offers' => [
                '@type' => 'Offer',
                'price' => $product->price,
                'priceCurrency' => 'VND',
                'availability' => 'https://schema.org/InStock',
            ],
        ]);
    }

    /**
     * Build article structured data
     */
    public function buildArticleStructuredData(Model $post): array
    {
        return $this->buildStructuredData('Article', [
            'headline' => $post->title,
            'description' => strip_tags($post->excerpt ?? ''),
            'image' => $post->thumbnail_path ? asset('storage/' . $post->thumbnail_path) : null,
            'datePublished' => $post->published_at?->toIso8601String(),
            'dateModified' => $post->updated_at->toIso8601String(),
            'publisher' => [
                '@type' => 'Organization',
                'name' => $this->siteName,
            ],
        ]);
    }
}
