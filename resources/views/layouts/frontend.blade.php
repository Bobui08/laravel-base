<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- SEO Meta Tags --}}
    <title>{{ $seo['title'] ?? config('app.name', 'Laravel') }}</title>
    <meta name="description" content="{{ $seo['description'] ?? '' }}">
    <meta name="keywords" content="{{ $seo['keywords'] ?? '' }}">
    <link rel="canonical" href="{{ $seo['canonical'] ?? url()->current() }}">

    {{-- Open Graph Tags --}}
    @isset($seo['og'])
        <meta property="og:title" content="{{ $seo['og']['title'] ?? '' }}">
        <meta property="og:description" content="{{ $seo['og']['description'] ?? '' }}">
        <meta property="og:image" content="{{ $seo['og']['image'] ?? '' }}">
        <meta property="og:url" content="{{ $seo['og']['url'] ?? '' }}">
        <meta property="og:type" content="{{ $seo['og']['type'] ?? 'website' }}">
        <meta property="og:site_name" content="{{ $seo['og']['site_name'] ?? config('app.name') }}">
    @endisset

    {{-- Twitter Card Tags --}}
    @isset($seo['twitter'])
        <meta name="twitter:card" content="{{ $seo['twitter']['card'] ?? 'summary_large_image' }}">
        <meta name="twitter:title" content="{{ $seo['twitter']['title'] ?? '' }}">
        <meta name="twitter:description" content="{{ $seo['twitter']['description'] ?? '' }}">
        <meta name="twitter:image" content="{{ $seo['twitter']['image'] ?? '' }}">
    @endisset

    {{-- Favicon --}}
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    {{-- Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Custom Frontend CSS --}}
    <link rel="stylesheet" href="{{ asset('frontend/css/style.css') }}">

    {{-- Custom CSS --}}
    @stack('styles')
    <style>
        body {
            font-family: 'Figtree', sans-serif;
        }
        .navbar-brand {
            font-weight: 600;
        }
        .footer {
            background-color: #f8f9fa;
            padding: 2rem 0;
            margin-top: 3rem;
        }
        .product-card {
            transition: transform 0.2s;
        }
        .product-card:hover {
            transform: translateY(-5px);
        }
        .product-card .card-img-top {
            height: 200px;
            object-fit: cover;
        }
    </style>
</head>
<body>
    {{-- Navigation --}}
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                {{ config('app.name', 'Laravel') }}
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ active_class('home') }}" href="{{ route('home') }}">Trang chủ</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ active_class('products.*') }}" href="{{ route('products.index') }}">Sản phẩm</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ active_class('posts.*') }}" href="{{ route('posts.index') }}">Bài viết</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ active_class('contact.*') }}" href="{{ route('contact.show') }}">Liên hệ</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    {{-- Flash Messages --}}
    <div class="container mt-3">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    </div>

    {{-- Main Content --}}
    <main>
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5>{{ config('app.name', 'Laravel') }}</h5>
                    <p class="text-muted">{{ setting('site_description', 'Chào mừng bạn đến với website của chúng tôi.') }}</p>
                </div>
                <div class="col-md-4">
                    <h5>Liên kết</h5>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('home') }}" class="text-decoration-none">Trang chủ</a></li>
                        <li><a href="{{ route('products.index') }}" class="text-decoration-none">Sản phẩm</a></li>
                        <li><a href="{{ route('posts.index') }}" class="text-decoration-none">Bài viết</a></li>
                        <li><a href="{{ route('contact.show') }}" class="text-decoration-none">Liên hệ</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h5>Liên hệ</h5>
                    <ul class="list-unstyled text-muted">
                        <li>Email: {{ setting('contact_email', 'contact@example.com') }}</li>
                        <li>Điện thoại: {{ setting('contact_phone', '0123 456 789') }}</li>
                        <li>Địa chỉ: {{ setting('contact_address', 'Hà Nội, Việt Nam') }}</li>
                    </ul>
                </div>
            </div>
            <hr>
            <div class="text-center text-muted">
                <small>&copy; {{ date('Y') }} {{ config('app.name', 'Laravel') }}. All rights reserved.</small>
            </div>
        </div>
    </footer>

    {{-- Structured Data --}}
    @isset($structuredData)
        <script type="application/ld+json">
            {!! json_encode($structuredData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
        </script>
    @endisset

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    {{-- Custom Frontend JS --}}
    <script src="{{ asset('frontend/js/script.js') }}"></script>

    {{-- Custom Scripts --}}
    @stack('scripts')
</body>
</html>
