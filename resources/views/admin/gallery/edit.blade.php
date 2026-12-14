@extends('layouts.admin')

@section('title', 'Edit Galeri')
@section('page_title', 'Edit Item Galeri')

@section('topbar_actions')
  <a href="{{ route('admin.gallery.index') }}" class="btn btn-outline">&larr; Kembali</a>
@endsection

@section('content')
  <div class="panel-card" style="max-width: 720px;">
    <form method="POST" action="{{ route('admin.gallery.update', $gallery) }}" enctype="multipart/form-data" class="admin-form">
      @csrf
      @method('PUT')

      <div class="form-group">
        <label for="title">Judul Foto / Video *</label>
        <input id="title" type="text" name="title" value="{{ old('title', $gallery->title) }}" required />
        @error('title')<small class="field-error">{{ $message }}</small>@enderror
      </div>

      <div class="form-group">
        <label>Media Saat Ini</label>
        @if($gallery->isVideo())
          <video controls style="max-width: 320px; border-radius: 12px; background: #000;">
            <source src="{{ $gallery->file_url }}" type="video/mp4" />
          </video>
        @else
          <img src="{{ $gallery->file_url }}" alt="{{ $gallery->title }}" style="max-width: 220px; border-radius: 12px; border: 1px solid var(--border-warm);" />
        @endif
      </div>

      <div class="form-grid-2">
        <div class="form-group">
          <label for="type">Jenis Media *</label>
          <select id="type" name="type" required>
            <option value="photo" {{ old('type', $gallery->type) === 'photo' ? 'selected' : '' }}>Foto (JPG, PNG, WEBP • Maks 4 MB)</option>
            <option value="video" {{ old('type', $gallery->type) === 'video' ? 'selected' : '' }}>Video (MP4, WEBM, MOV • Maks 50 MB)</option>
          </select>
          @error('type')<small class="field-error">{{ $message }}</small>@enderror
        </div>

        <div class="form-group">
          <label for="file">Ganti File (Opsional)</label>
          <input id="file" type="file" name="file" accept="image/jpeg,image/png,image/webp,video/mp4,video/webm,video/quicktime" />
          @error('file')<small class="field-error">{{ $message }}</small>@enderror
        </div>
      </div>

      <div class="form-group">
        <label for="description">Deskripsi Singkat</label>
        <textarea id="description" name="description" rows="3">{{ old('description', $gallery->description) }}</textarea>
        @error('description')<small class="field-error">{{ $message }}</small>@enderror
      </div>

      <label style="display: flex; align-items: center; gap: 0.5rem; font-weight: 700; font-size: 0.9rem;">
        <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $gallery->is_featured) ? 'checked' : '' }} />
        <span>Tampilkan sebagai unggulan di Homepage</span>
      </label>

      <div>
        <button type="submit" class="btn btn-primary">Perbarui Galeri</button>
      </div>
    </form>
  </div>
@endsection
