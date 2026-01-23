@extends('layouts.frontend')

@section('content')
<div class="container py-5">
    {{-- Breadcrumb --}}
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Trang chủ</a></li>
            <li class="breadcrumb-item"><a href="{{ route('posts.index') }}">Bài viết</a></li>
            <li class="breadcrumb-item active">{{ $post->title }}</li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-lg-8">
            <article>
                {{-- Header --}}
                <header class="mb-4">
                    <h1>{{ $post->title }}</h1>
                    <p class="text-muted">
                        <i class="bi bi-calendar me-1"></i>
                        {{ format_date($post->published_at, 'd/m/Y H:i') }}
                    </p>
                </header>

                {{-- Featured Image --}}
                @if($post->thumbnail_path)
                    <figure class="mb-4">
                        <img src="{{ storage_url($post->thumbnail_path) }}" class="img-fluid rounded" alt="{{ $post->title }}">
                    </figure>
                @endif

                {{-- Excerpt --}}
                @if($post->excerpt)
                    <div class="lead mb-4">
                        {{ $post->excerpt }}
                    </div>
                @endif

                {{-- Content --}}
                <div class="content">
                    {!! $post->content !!}
                </div>

                {{-- Share --}}
                <div class="mt-5 pt-4 border-top">
                    <h5>Chia sẻ bài viết</h5>
                    <div class="d-flex gap-2">
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" 
                           class="btn btn-primary btn-sm" target="_blank">
                            <i class="bi bi-facebook"></i> Facebook
                        </a>
                        <a href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ urlencode($post->title) }}" 
                           class="btn btn-info btn-sm text-white" target="_blank">
                            <i class="bi bi-twitter"></i> Twitter
                        </a>
                    </div>
                </div>
            </article>
        </div>

        {{-- Sidebar --}}
        <div class="col-lg-4">
            @if($relatedPosts->count())
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Bài viết liên quan</h5>
                    </div>
                    <div class="list-group list-group-flush">
                        @foreach($relatedPosts as $relatedPost)
                            <a href="{{ route('posts.show', $relatedPost) }}" class="list-group-item list-group-item-action">
                                <div class="d-flex w-100 justify-content-between">
                                    <h6 class="mb-1">{{ $relatedPost->title }}</h6>
                                </div>
                                <small class="text-muted">{{ format_date($relatedPost->published_at) }}</small>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
