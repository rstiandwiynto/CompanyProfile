@extends('layouts.admin')

@section('title', 'Tulis Berita Baru')
@section('page_title', 'Tulis Berita Baru')

@section('topbar_actions')
  <a href="{{ route('admin.news.index') }}" class="btn btn-outline">&larr; Kembali</a>
@endsection

@section('content')
  <div class="panel-card">
    <form method="POST" action="{{ route('admin.news.store') }}" enctype="multipart/form-data" class="admin-form">
      @csrf
      <div class="form-grid-2">
        <div class="form-group">
          <label for="title">Judul Berita *</label>
          <input id="title" type="text" name="title" value="{{ old('title') }}" required />
          @error('title')<small class="field-error">{{ $message }}</small>@enderror
        </div>

        <div class="form-group">
          <label for="slug">Slug URL (Opsional)</label>
          <input id="slug" type="text" name="slug" value="{{ old('slug') }}" placeholder="Otomatis dari judul jika dikosongkan" />
          @error('slug')<small class="field-error">{{ $message }}</small>@enderror
        </div>
      </div>

      <div class="form-grid-2">
        <div class="form-group">
          <label for="category_id">Kategori *</label>
          <select id="category_id" name="category_id" required>
            <option value="">-- Pilih Kategori --</option>
            @foreach($categories as $category)
              <option value="{{ $category->id }}" {{ (string) old('category_id') === (string) $category->id ? 'selected' : '' }}>
                {{ $category->name }}
              </option>
            @endforeach
          </select>
          @error('category_id')<small class="field-error">{{ $message }}</small>@enderror
        </div>

        <div class="form-group">
          <label for="status">Status Publikasi *</label>
          <select id="status" name="status" required>
            <option value="draft" {{ old('status') === 'draft' ? 'selected' : '' }}>Draft (Disimpan saja)</option>
            <option value="published" {{ old('status', 'published') === 'published' ? 'selected' : '' }}>Published (Tampil di Website)</option>
          </select>
          @error('status')<small class="field-error">{{ $message }}</small>@enderror
        </div>
      </div>

      <div class="form-group">
        <label for="thumbnail">Gambar Thumbnail (JPG, PNG, WEBP • Maks 2 MB)</label>
        <input id="thumbnail" type="file" name="thumbnail" accept="image/jpeg,image/png,image/webp" />
        @error('thumbnail')<small class="field-error">{{ $message }}</small>@enderror
      </div>

      <div class="form-group">
        <label for="excerpt">Ringkasan Singkat</label>
        <textarea id="excerpt" name="excerpt" rows="2" placeholder="Ringkasan pendek yang tampil di kartu berita...">{{ old('excerpt') }}</textarea>
        @error('excerpt')<small class="field-error">{{ $message }}</small>@enderror
      </div>

      <div class="form-group">
        <label for="content">Isi Berita Lengkap *</label>
        <textarea id="content" name="content" rows="8" required>{{ old('content') }}</textarea>
        @error('content')<small class="field-error">{{ $message }}</small>@enderror
      </div>

      <div>
        <button type="submit" class="btn btn-primary">Simpan Berita</button>
      </div>
    </form>
  </div>
@endsection
