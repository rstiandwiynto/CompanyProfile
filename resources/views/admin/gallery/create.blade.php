@extends('layouts.admin')

@section('title', 'Tambah Galeri')
@section('page_title', 'Tambah Foto atau Video Galeri')

@section('topbar_actions')
  <a href="{{ route('admin.gallery.index') }}" class="btn btn-outline">&larr; Kembali</a>
@endsection

@section('content')
  <div class="panel-card" style="max-width: 720px;">
    <form method="POST" action="{{ route('admin.gallery.store') }}" enctype="multipart/form-data" class="admin-form">
      @csrf
      <div class="form-group">
        <label for="title">Judul Foto / Video *</label>
        <input id="title" type="text" name="title" value="{{ old('title') }}" required />
        @error('title')<small class="field-error">{{ $message }}</small>@enderror
      </div>

      <div class="form-grid-2">
        <div class="form-group">
          <label for="type">Jenis Media *</label>
          <select id="type" name="type" required>
            <option value="photo" {{ old('type', 'photo') === 'photo' ? 'selected' : '' }}>Foto (JPG, PNG, WEBP • Maks 4 MB)</option>
            <option value="video" {{ old('type') === 'video' ? 'selected' : '' }}>Video (MP4, WEBM, MOV • Maks 50 MB)</option>
          </select>
          @error('type')<small class="field-error">{{ $message }}</small>@enderror
        </div>

        <div class="form-group">
          <label for="file">Upload File *</label>
          <input id="file" type="file" name="file" required accept="image/jpeg,image/png,image/webp,video/mp4,video/webm,video/quicktime" />
          @error('file')<small class="field-error">{{ $message }}</small>@enderror
        </div>
      </div>

      <div class="form-group">
        <label for="description">Deskripsi Singkat</label>
        <textarea id="description" name="description" rows="3">{{ old('description') }}</textarea>
        @error('description')<small class="field-error">{{ $message }}</small>@enderror
      </div>

      <label style="display: flex; align-items: center; gap: 0.5rem; font-weight: 700; font-size: 0.9rem;">
        <input type="checkbox" name="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }} />
        <span>Tampilkan sebagai unggulan di Homepage</span>
      </label>

      <div>
        <button type="submit" class="btn btn-primary">Simpan ke Galeri</button>
      </div>
    </form>
  </div>
@endsection
