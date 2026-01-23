@extends('layouts.frontend')

@section('content')
<div class="container py-5">
    {{-- Hero Section --}}
    <div class="p-5 mb-5 bg-light rounded-3 text-center">
        <h1 class="display-5 fw-bold">Chào mừng đến với {{ config('app.name') }}</h1>
        <p class="lead">Khám phá các sản phẩm và dịch vụ chất lượng của chúng tôi.</p>
        <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg">Xem sản phẩm</a>
    </div>

    {{-- Featured Products --}}
    @if($products->count())
    <section class="mb-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="mb-0">Sản phẩm nổi bật</h2>
            <a href="{{ route('products.index') }}" class="btn btn-outline-primary">Xem tất cả</a>
        </div>
        <div class="row">
            @foreach($products as $product)
                <div class="col-md-3 mb-4">
                    <div class="card product-card h-100">
                        @if($product->thumbnail_path)
                            <img src="{{ storage_url($product->thumbnail_path) }}" class="card-img-top" alt="{{ $product->name }}">
                        @else
                            <img src="{{ placeholder_image(300, 200) }}" class="card-img-top" alt="{{ $product->name }}">
                        @endif
                        <div class="card-body">
                            <h5 class="card-title">{{ $product->name }}</h5>
                            <p class="card-text text-muted">{{ excerpt($product->description ?? '', 80) }}</p>
                            <p class="h5 text-primary mb-3">{{ $product->formatted_price }}</p>
                            <a href="{{ route('products.show', $product) }}" class="btn btn-primary btn-sm">Chi tiết</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
    @endif

    {{-- Latest Posts --}}
    @if($posts->count())
    <section>
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="mb-0">Bài viết mới</h2>
            <a href="{{ route('posts.index') }}" class="btn btn-outline-primary">Xem tất cả</a>
        </div>
        <div class="row">
            @foreach($posts as $post)
                <div class="col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="row g-0">
                            <div class="col-md-4">
                                @if($post->thumbnail_path)
                                    <img src="{{ storage_url($post->thumbnail_path) }}" class="img-fluid rounded-start h-100" style="object-fit: cover;" alt="{{ $post->title }}">
                                @else
                                    <img src="{{ placeholder_image(200, 150) }}" class="img-fluid rounded-start h-100" style="object-fit: cover;" alt="{{ $post->title }}">
                                @endif
                            </div>
                            <div class="col-md-8">
                                <div class="card-body">
                                    <h5 class="card-title">{{ $post->title }}</h5>
                                    <p class="card-text text-muted">{{ excerpt($post->excerpt ?? '', 100) }}</p>
                                    <p class="card-text">
                                        <small class="text-muted">{{ format_date($post->published_at) }}</small>
                                    </p>
                                    <a href="{{ route('posts.show', $post) }}" class="stretched-link"></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
    @endif
</div>
@endsection
