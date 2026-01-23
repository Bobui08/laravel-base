@extends('layouts.frontend')

@section('content')
    <div class="container py-5">
        {{-- Breadcrumb --}}
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Trang chủ</a></li>
                <li class="breadcrumb-item"><a href="{{ route('products.index') }}">Sản phẩm</a></li>
                <li class="breadcrumb-item active">{{ $product->name }}</li>
            </ol>
        </nav>

        <div class="row">
            {{-- Product Image --}}
            <div class="col-md-5 mb-4">
                @if ($product->thumbnail_path)
                    <img src="{{ storage_url($product->thumbnail_path) }}" class="img-fluid rounded"
                        alt="{{ $product->name }}">
                @else
                    <img src="{{ placeholder_image(500, 400) }}" class="img-fluid rounded" alt="{{ $product->name }}">
                @endif
            </div>

            {{-- Product Info --}}
            <div class="col-md-7">
                <h1 class="mb-3">{{ $product->name }}</h1>

                @if ($product->category)
                    <p class="text-muted">
                        Danh mục: <a
                            href="{{ route('products.index', ['category' => $product->category->slug]) }}">{{ $product->category->name }}</a>
                    </p>
                @endif

                <h2 class="text-primary mb-4">{{ $product->formatted_price }}</h2>

                @if ($product->description)
                    <div class="mb-4">
                        <h5>Mô tả ngắn</h5>
                        {{ $product->description }}
                    </div>
                @endif

                {{-- Add to cart button placeholder --}}
                <div class="d-grid gap-2 d-md-flex mb-4">
                    <button class="btn btn-primary btn-lg">
                        <i class="bi bi-cart-plus me-2"></i>Thêm vào giỏ
                    </button>
                    <button class="btn btn-outline-secondary btn-lg">
                        <i class="bi bi-heart me-2"></i>Yêu thích
                    </button>
                </div>
            </div>
        </div>

        {{-- Product Content --}}
        @if ($product->content)
            <div class="mt-5">
                <h3>Chi tiết sản phẩm</h3>
                <hr>
                <div class="content">
                    {!! $product->content !!}
                </div>
            </div>
        @endif

        {{-- Related Products --}}
        @if ($relatedProducts->count())
            <div class="mt-5">
                <h3>Sản phẩm liên quan</h3>
                <hr>
                <div class="row">
                    @foreach ($relatedProducts as $relatedProduct)
                        <div class="col-md-3 mb-4">
                            <div class="card product-card h-100">
                                @if ($relatedProduct->thumbnail_path)
                                    <img src="{{ storage_url($relatedProduct->thumbnail_path) }}" class="card-img-top"
                                        alt="{{ $relatedProduct->name }}">
                                @else
                                    <img src="{{ placeholder_image(300, 200) }}" class="card-img-top"
                                        alt="{{ $relatedProduct->name }}">
                                @endif
                                <div class="card-body">
                                    <h5 class="card-title">{{ $relatedProduct->name }}</h5>
                                    <p class="h6 text-primary">{{ $relatedProduct->formatted_price }}</p>
                                    <a href="{{ route('products.show', $relatedProduct) }}"
                                        class="btn btn-outline-primary btn-sm">Chi tiết</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
@endsection
