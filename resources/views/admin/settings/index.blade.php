@extends('layouts.admin')
@section('title', 'Cài đặt')
@section('breadcrumb')<li class="breadcrumb-item active">Cài đặt</li>@endsection
@section('content')
<h1 class="h3 mb-4">Cài đặt</h1>

<div class="row">
    {{-- General Settings --}}
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header"><h5 class="mb-0">Cài đặt chung</h5></div>
            <div class="card-body">
                <form action="{{ route('admin.settings.general') }}" method="POST">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Tên website</label>
                        <input type="text" class="form-control" name="site_name" value="{{ setting('site_name', config('app.name')) }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Mô tả website</label>
                        <textarea class="form-control" name="site_description" rows="3">{{ setting('site_description') }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email liên hệ</label>
                        <input type="email" class="form-control" name="contact_email" value="{{ setting('contact_email') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Điện thoại</label>
                        <input type="text" class="form-control" name="contact_phone" value="{{ setting('contact_phone') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Địa chỉ</label>
                        <textarea class="form-control" name="contact_address" rows="2">{{ setting('contact_address') }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check me-1"></i> Lưu</button>
                </form>
            </div>
        </div>
    </div>

    {{-- SEO Settings --}}
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header"><h5 class="mb-0">Cài đặt SEO</h5></div>
            <div class="card-body">
                <form action="{{ route('admin.settings.seo') }}" method="POST">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">SEO Title mặc định</label>
                        <input type="text" class="form-control" name="seo_title" value="{{ setting('seo_title') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">SEO Description mặc định</label>
                        <textarea class="form-control" name="seo_description" rows="3">{{ setting('seo_description') }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">SEO Keywords mặc định</label>
                        <input type="text" class="form-control" name="seo_keywords" value="{{ setting('seo_keywords') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Google Analytics ID</label>
                        <input type="text" class="form-control" name="google_analytics" value="{{ setting('google_analytics') }}" placeholder="G-XXXXXXXXXX">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Facebook Pixel ID</label>
                        <input type="text" class="form-control" name="facebook_pixel" value="{{ setting('facebook_pixel') }}">
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check me-1"></i> Lưu</button>
                </form>
            </div>
        </div>
    </div>

    {{-- Social Settings --}}
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header"><h5 class="mb-0">Mạng xã hội</h5></div>
            <div class="card-body">
                <form action="{{ route('admin.settings.social') }}" method="POST">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Facebook URL</label>
                        <input type="url" class="form-control" name="facebook_url" value="{{ setting('facebook_url') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Twitter/X URL</label>
                        <input type="url" class="form-control" name="twitter_url" value="{{ setting('twitter_url') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Instagram URL</label>
                        <input type="url" class="form-control" name="instagram_url" value="{{ setting('instagram_url') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">YouTube URL</label>
                        <input type="url" class="form-control" name="youtube_url" value="{{ setting('youtube_url') }}">
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check me-1"></i> Lưu</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
