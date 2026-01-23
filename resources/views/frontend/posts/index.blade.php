@extends('layouts.frontend')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-lg-8">
            <h1 class="mb-4">Bài viết</h1>

            {{-- Search --}}
            <form action="{{ route('posts.index') }}" method="GET" class="mb-4">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="Tìm kiếm bài viết..." value="{{ request('search') }}">
                    <button class="btn btn-primary" type="submit">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </form>

            @if($posts->count())
                @foreach($posts as $post)
                    <article class="card mb-4">
                        <div class="row g-0">
                            <div class="col-md-4">
                                @if($post->thumbnail_path)
                                    <img src="{{ storage_url($post->thumbnail_path) }}" class="img-fluid rounded-start h-100" style="object-fit: cover;" alt="{{ $post->title }}">
                                @else
                                    <img src="{{ placeholder_image(300, 200) }}" class="img-fluid rounded-start h-100" style="object-fit: cover;" alt="{{ $post->title }}">
                                @endif
                            </div>
                            <div class="col-md-8">
                                <div class="card-body">
                                    <h2 class="card-title h5">
                                        <a href="{{ route('posts.show', $post) }}" class="text-decoration-none text-dark">
                                            {{ $post->title }}
                                        </a>
                                    </h2>
                                    <p class="card-text text-muted">{{ excerpt($post->excerpt ?? '', 150) }}</p>
                                    <p class="card-text">
                                        <small class="text-muted">
                                            <i class="bi bi-calendar me-1"></i>
                                            {{ format_date($post->published_at) }}
                                        </small>
                                    </p>
                                    <a href="{{ route('posts.show', $post) }}" class="btn btn-outline-primary btn-sm">
                                        Đọc tiếp <i class="bi bi-arrow-right ms-1"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </article>
                @endforeach

                {{-- Pagination --}}
                <div class="d-flex justify-content-center">
                    {{ $posts->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <p class="text-muted">Không tìm thấy bài viết nào.</p>
                </div>
            @endif
        </div>

        {{-- Sidebar --}}
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Về chúng tôi</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted">{{ setting('site_description', 'Chào mừng bạn đến với website của chúng tôi.') }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
