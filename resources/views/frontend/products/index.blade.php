@extends('layouts.frontend')

@section('content')
<div class="container py-5">
    <div class="row">
        {{-- Sidebar --}}
        <div class="col-md-3 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Danh mục</h5>
                </div>
                <div class="list-group list-group-flush">
                    <a href="{{ route('products.index') }}" class="list-group-item list-group-item-action {{ !request('category') ? 'active' : '' }}">
                        Tất cả sản phẩm
                    </a>
                    @foreach($categories as $category)
                        <a href="{{ route('products.index', ['category' => $category->slug]) }}" 
                           class="list-group-item list-group-item-action {{ request('category') == $category->slug ? 'active' : '' }}">
                            {{ $category->name }}
                        </a>
                    @endforeach
                </div>
            </div>

            {{-- Filter --}}
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="mb-0">Sắp xếp</h5>
                </div>
                <div class="card-body">
                    <select class="form-select" onchange="window.location.href=this.value">
                        <option value="{{ route('products.index', array_merge(request()->except('sort'), ['sort' => 'latest'])) }}" {{ request('sort') == 'latest' ? 'selected' : '' }}>
                            Mới nhất
                        </option>
                        <option value="{{ route('products.index', array_merge(request()->except('sort'), ['sort' => 'price_asc'])) }}" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>
                            Giá tăng dần
                        </option>
                        <option value="{{ route('products.index', array_merge(request()->except('sort'), ['sort' => 'price_desc'])) }}" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>
                            Giá giảm dần
                        </option>
                        <option value="{{ route('products.index', array_merge(request()->except('sort'), ['sort' => 'name'])) }}" {{ request('sort') == 'name' ? 'selected' : '' }}>
                            Tên A-Z
                        </option>
                    </select>
                </div>
            </div>
        </div>

        {{-- Product List --}}
        <div class="col-md-9">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">Sản phẩm</h1>
                <span class="text-muted">{{ $products->total() }} sản phẩm</span>
            </div>

            {{-- Search --}}
            <form action="{{ route('products.index') }}" method="GET" class="mb-4">
                @if(request('category'))
                    <input type="hidden" name="category" value="{{ request('category') }}">
                @endif
                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="Tìm kiếm sản phẩm..." value="{{ request('search') }}">
                    <button class="btn btn-primary" type="submit">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </form>

            @if($products->count())
                <div class="row">
                    @foreach($products as $product)
                        <div class="col-md-4 mb-4">
                            <div class="card product-card h-100">
                                @if($product->thumbnail_path)
                                    <img src="{{ storage_url($product->thumbnail_path) }}" class="card-img-top" alt="{{ $product->name }}">
                                @else
                                    <img src="{{ placeholder_image(300, 200) }}" class="card-img-top" alt="{{ $product->name }}">
                                @endif
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title">{{ $product->name }}</h5>
                                    <p class="card-text text-muted flex-grow-1">{{ excerpt($product->description ?? '', 80) }}</p>
                                    <p class="h5 text-primary mb-3">{{ $product->formatted_price }}</p>
                                    <a href="{{ route('products.show', $product) }}" class="btn btn-primary">Chi tiết</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Pagination --}}
                <div class="d-flex justify-content-center">
                    {{ $products->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <p class="text-muted">Không tìm thấy sản phẩm nào.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
