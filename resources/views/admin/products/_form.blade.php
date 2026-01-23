<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Thông tin sản phẩm</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label for="name" class="form-label">Tên sản phẩm <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                           id="name" name="name" value="{{ old('name', $product->name ?? '') }}" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="slug" class="form-label">Slug <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('slug') is-invalid @enderror" 
                           id="slug" name="slug" value="{{ old('slug', $product->slug ?? '') }}" required>
                    @error('slug')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="form-text">Để trống để tự động tạo từ tên.</div>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Mô tả ngắn</label>
                    <textarea class="form-control @error('description') is-invalid @enderror" 
                              id="description" name="description" rows="3">{{ old('description', $product->description ?? '') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="content" class="form-label">Nội dung chi tiết</label>
                    <textarea class="form-control @error('content') is-invalid @enderror" 
                              id="content" name="content" rows="10">{{ old('content', $product->content ?? '') }}</textarea>
                    @error('content')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        {{-- SEO --}}
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">SEO</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label for="seo_title" class="form-label">SEO Title</label>
                    <input type="text" class="form-control @error('seo_title') is-invalid @enderror" 
                           id="seo_title" name="seo_title" value="{{ old('seo_title', $product->seo_title ?? '') }}">
                    @error('seo_title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="seo_description" class="form-label">SEO Description</label>
                    <textarea class="form-control @error('seo_description') is-invalid @enderror" 
                              id="seo_description" name="seo_description" rows="3">{{ old('seo_description', $product->seo_description ?? '') }}</textarea>
                    @error('seo_description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="seo_keywords" class="form-label">SEO Keywords</label>
                    <input type="text" class="form-control @error('seo_keywords') is-invalid @enderror" 
                           id="seo_keywords" name="seo_keywords" value="{{ old('seo_keywords', $product->seo_keywords ?? '') }}">
                    @error('seo_keywords')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        {{-- Publish --}}
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Xuất bản</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label for="status" class="form-label">Trạng thái <span class="text-danger">*</span></label>
                    <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                        <option value="draft" {{ old('status', $product->status ?? 'draft') == 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="published" {{ old('status', $product->status ?? '') == 'published' ? 'selected' : '' }}>Published</option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="published_at" class="form-label">Ngày xuất bản</label>
                    <input type="datetime-local" class="form-control @error('published_at') is-invalid @enderror" 
                           id="published_at" name="published_at" 
                           value="{{ old('published_at', isset($product->published_at) ? $product->published_at->format('Y-m-d\TH:i') : '') }}">
                    @error('published_at')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check me-1"></i>
                        {{ isset($product) ? 'Cập nhật' : 'Tạo mới' }}
                    </button>
                </div>
            </div>
        </div>

        {{-- Category --}}
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Danh mục</h5>
            </div>
            <div class="card-body">
                <select class="form-select @error('category_id') is-invalid @enderror" id="category_id" name="category_id">
                    <option value="">-- Chọn danh mục --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $product->category_id ?? '') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        {{-- Price --}}
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Giá</h5>
            </div>
            <div class="card-body">
                <div class="input-group">
                    <input type="number" class="form-control @error('price') is-invalid @enderror" 
                           id="price" name="price" value="{{ old('price', $product->price ?? 0) }}" 
                           min="0" step="1000" required>
                    <span class="input-group-text">₫</span>
                </div>
                @error('price')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>
        </div>

        {{-- Thumbnail --}}
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Ảnh đại diện</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <input type="text" class="form-control @error('thumbnail_path') is-invalid @enderror" 
                           id="thumbnail_path" name="thumbnail_path" 
                           value="{{ old('thumbnail_path', $product->thumbnail_path ?? '') }}"
                           placeholder="uploads/image.jpg">
                    @error('thumbnail_path')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="form-text">Đường dẫn ảnh trong storage.</div>
                </div>
                
                @if(isset($product) && $product->thumbnail_path)
                    <div class="mt-2">
                        <img src="{{ storage_url($product->thumbnail_path) }}" class="img-fluid rounded" alt="Thumbnail">
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
// Auto generate slug from name
document.getElementById('name').addEventListener('blur', function() {
    const slugField = document.getElementById('slug');
    if (!slugField.value) {
        const slug = this.value
            .toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .replace(/đ/g, 'd')
            .replace(/[^a-z0-9\s-]/g, '')
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-')
            .trim();
        slugField.value = slug;
    }
});
</script>
@endpush
