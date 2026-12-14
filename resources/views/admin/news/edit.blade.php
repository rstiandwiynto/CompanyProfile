@extends('layouts.admin')

@section('title', 'Edit Berita')
@section('page_title', 'Edit Berita')

@section('topbar_actions')
  <a href="{{ route('admin.news.index') }}" class="btn btn-outline">&larr; Kembali</a>
@endsection

@section('content')
  <div class="panel-card">
    <form method="POST" action="{{ route('admin.news.update', $article) }}" enctype="multipart/form-data" class="admin-form">
      @csrf
      @method('PUT')

      <div class="form-grid-2">
        <div class="form-group">
          <label for="title">Judul Berita *</label>
          <input id="title" type="text" name="title" value="{{ old('title', $article->title) }}" required />
          @error('title')<small class="field-error">{{ $message }}</small>@enderror
        </div>

        <div class="form-group">
          <label for="slug">Slug URL</label>
          <input id="slug" type="text" name="slug" value="{{ old('slug', $article->slug) }}" />
          @error('slug')<small class="field-error">{{ $message }}</small>@enderror
        </div>
      </div>

      <div class="form-grid-2">
        <div class="form-group">
          <label for="category_id">Kategori *</label>
          <select id="category_id" name="category_id" required>
            @foreach($categories as $category)
              <option value="{{ $category->id }}" {{ (string) old('category_id', $article->category_id) === (string) $category->id ? 'selected' : '' }}>
                {{ $category->name }}
              </option>
            @endforeach
          </select>
          @error('category_id')<small class="field-error">{{ $message }}</small>@enderror
        </div>

        <div class="form-group">
          <label for="status">Status Publikasi *</label>
          <select id="status" name="status" required>
            <option value="draft" {{ old('status', $article->status) === 'draft' ? 'selected' : '' }}>Draft</option>
            <option value="published" {{ old('status', $article->status) === 'published' ? 'selected' : '' }}>Published</option>
          </select>
          @error('status')<small class="field-error">{{ $message }}</small>@enderror
        </div>
      </div>

      <div class="form-group">
        <label for="thumbnail">Ganti Gambar Thumbnail (JPG, PNG, WEBP • Maks 2 MB)</label>
        @if($article->thumbnail_url)
          <div style="margin-bottom: 0.45rem;">
            <img src="{{ $article->thumbnail_url }}" alt="{{ $article->title }}" class="thumb-preview" style="width: 140px; height: 90px;" />
          </div>
        @endif
        <input id="thumbnail" type="file" name="thumbnail" accept="image/jpeg,image/png,image/webp" />
        @error('thumbnail')<small class="field-error">{{ $message }}</small>@enderror
      </div>

      <div class="form-group">
        <label for="excerpt">Ringkasan Singkat</label>
        <textarea id="excerpt" name="excerpt" rows="2">{{ old('excerpt', $article->excerpt) }}</textarea>
        @error('excerpt')<small class="field-error">{{ $message }}</small>@enderror
      </div>

      <div class="form-group">
        <label for="content">Isi Berita Lengkap *</label>
        <textarea id="content" name="content" rows="8" required>{{ old('content', $article->content) }}</textarea>
        @error('content')<small class="field-error">{{ $message }}</small>@enderror
      </div>

      <div>
        <button type="submit" class="btn btn-primary">Perbarui Berita</button>
      </div>
    </form>
  </div>
@endsection
