@extends('layouts.admin')
@section('page-title', 'Edit Artikel')

@section('content')
<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('admin.articles.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h5 class="fw-bold mb-0">Edit Artikel</h5>
        <p class="text-muted small mb-0">{{ Str::limit($article->title, 60) }}</p>
    </div>
</div>

<div class="admin-card" style="max-width:780px;">
    <div class="card-head"><h6><i class="bi bi-pencil me-2 text-warning"></i>Form Edit Artikel</h6></div>
    <div class="p-4">
        <form action="{{ route('admin.articles.update', $article) }}" method="POST">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label fw-semibold small">Judul <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                           value="{{ old('title', $article->title) }}" required>
                    @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-sm-6">
                    <label class="form-label fw-semibold small">Kategori <span class="text-danger">*</span></label>
                    <select name="category" class="form-select @error('category') is-invalid @enderror" required>
                        @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ old('category', $article->category) === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                    @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-sm-6">
                    <label class="form-label fw-semibold small">Negara Terkait</label>
                    <select name="country_id" class="form-select @error('country_id') is-invalid @enderror">
                        <option value="">— Global / Tidak Spesifik —</option>
                        @foreach($countries as $c)
                        <option value="{{ $c->id }}" {{ old('country_id', $article->country_id) == $c->id ? 'selected' : '' }}>
                            {{ $c->country_name }}
                        </option>
                        @endforeach
                    </select>
                    @error('country_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold small">Ringkasan</label>
                    <textarea name="summary" class="form-control @error('summary') is-invalid @enderror"
                              rows="2" maxlength="500">{{ old('summary', $article->summary) }}</textarea>
                    @error('summary')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold small">Konten</label>
                    <textarea name="content" class="form-control @error('content') is-invalid @enderror"
                              rows="8">{{ old('content', $article->content) }}</textarea>
                    @error('content')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-sm-8">
                    <label class="form-label fw-semibold small">URL Gambar</label>
                    <input type="text" name="image" class="form-control @error('image') is-invalid @enderror"
                           value="{{ old('image', $article->image) }}" placeholder="https://…">
                    @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-sm-4">
                    <label class="form-label fw-semibold small">Status <span class="text-danger">*</span></label>
                    <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                        <option value="Draft"     {{ old('status', $article->status) === 'Draft'     ? 'selected' : '' }}>Draft</option>
                        <option value="Published" {{ old('status', $article->status) === 'Published' ? 'selected' : '' }}>Published</option>
                    </select>
                    @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-warning px-4">
                    <i class="bi bi-check-lg me-1"></i> Perbarui
                </button>
                <a href="{{ route('admin.articles.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
