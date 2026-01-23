@extends('layouts.admin')

@section('title', 'Dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Dashboard</h1>
    <span class="text-muted">{{ now()->format('d/m/Y') }}</span>
</div>

{{-- Statistics Cards --}}
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card stat-card bg-primary text-white">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-white bg-opacity-25 text-white me-3">
                    <i class="bi bi-box"></i>
                </div>
                <div>
                    <h3 class="mb-0">{{ $stats['products']['total'] }}</h3>
                    <small>Sản phẩm</small>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0 pt-0">
                <small>
                    {{ $stats['products']['published'] }} published | 
                    {{ $stats['products']['draft'] }} draft
                </small>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card stat-card bg-success text-white">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-white bg-opacity-25 text-white me-3">
                    <i class="bi bi-file-text"></i>
                </div>
                <div>
                    <h3 class="mb-0">{{ $stats['posts']['total'] }}</h3>
                    <small>Bài viết</small>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0 pt-0">
                <small>
                    {{ $stats['posts']['published'] }} published | 
                    {{ $stats['posts']['draft'] }} draft
                </small>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card stat-card bg-warning text-dark">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-white bg-opacity-25 text-dark me-3">
                    <i class="bi bi-folder"></i>
                </div>
                <div>
                    <h3 class="mb-0">{{ $stats['categories']['total'] }}</h3>
                    <small>Danh mục</small>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0 pt-0">
                <small>{{ $stats['categories']['active'] }} active</small>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card stat-card bg-info text-white">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-white bg-opacity-25 text-white me-3">
                    <i class="bi bi-people"></i>
                </div>
                <div>
                    <h3 class="mb-0">{{ $stats['users']['total'] }}</h3>
                    <small>Người dùng</small>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0 pt-0">
                <small>{{ $stats['users']['admins'] }} admins</small>
            </div>
        </div>
    </div>
</div>

<div class="row">
    {{-- Recent Products --}}
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Sản phẩm mới</h5>
                <a href="{{ route('admin.products.index') }}" class="btn btn-sm btn-outline-primary">Xem tất cả</a>
            </div>
            <div class="card-body p-0">
                @if($recentProducts->count())
                    <div class="list-group list-group-flush">
                        @foreach($recentProducts as $product)
                            <a href="{{ route('admin.products.edit', $product) }}" class="list-group-item list-group-item-action">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1">{{ $product->name }}</h6>
                                        <small class="text-muted">{{ format_price($product->price) }}</small>
                                    </div>
                                    <span class="badge bg-{{ $product->status === 'published' ? 'success' : 'secondary' }}">
                                        {{ $product->status }}
                                    </span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-4 text-muted">
                        Chưa có sản phẩm nào
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Recent Posts --}}
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Bài viết mới</h5>
                <a href="{{ route('admin.posts.index') }}" class="btn btn-sm btn-outline-primary">Xem tất cả</a>
            </div>
            <div class="card-body p-0">
                @if($recentPosts->count())
                    <div class="list-group list-group-flush">
                        @foreach($recentPosts as $post)
                            <a href="{{ route('admin.posts.edit', $post) }}" class="list-group-item list-group-item-action">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1">{{ $post->title }}</h6>
                                        <small class="text-muted">{{ format_date($post->created_at) }}</small>
                                    </div>
                                    <span class="badge bg-{{ $post->status === 'published' ? 'success' : 'secondary' }}">
                                        {{ $post->status }}
                                    </span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-4 text-muted">
                        Chưa có bài viết nào
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Quick Actions --}}
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Thao tác nhanh</h5>
    </div>
    <div class="card-body">
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
                <i class="bi bi-plus me-1"></i> Thêm sản phẩm
            </a>
            <a href="{{ route('admin.posts.create') }}" class="btn btn-success">
                <i class="bi bi-plus me-1"></i> Thêm bài viết
            </a>
            <a href="{{ route('admin.categories.create') }}" class="btn btn-warning">
                <i class="bi bi-plus me-1"></i> Thêm danh mục
            </a>
            <a href="{{ route('admin.users.create') }}" class="btn btn-info">
                <i class="bi bi-plus me-1"></i> Thêm người dùng
            </a>
        </div>
    </div>
</div>
@endsection
