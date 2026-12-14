@extends('layouts.admin')

@section('title', 'Tambah Kategori')
@section('page_title', 'Tambah Kategori Berita')

@section('topbar_actions')
  <a href="{{ route('admin.categories.index') }}" class="btn btn-outline">&larr; Kembali</a>
@endsection

@section('content')
  <div class="panel-card" style="max-width: 680px;">
    <form method="POST" action="{{ route('admin.categories.store') }}" class="admin-form">
      @csrf
      <div class="form-group">
        <label for="name">Nama Kategori *</label>
        <input id="name" type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Inovasi Menu" />
        @error('name')<small class="field-error">{{ $message }}</small>@enderror
      </div>

      <div class="form-group">
        <label for="slug">Slug URL (Opsional)</label>
        <input id="slug" type="text" name="slug" value="{{ old('slug') }}" placeholder="otomatis-jika-kosong" />
        @error('slug')<small class="field-error">{{ $message }}</small>@enderror
      </div>

      <div class="form-group">
        <label for="description">Deskripsi</label>
        <textarea id="description" name="description" rows="3" placeholder="Deskripsi singkat kategori...">{{ old('description') }}</textarea>
        @error('description')<small class="field-error">{{ $message }}</small>@enderror
      </div>

      <div>
        <button type="submit" class="btn btn-primary">Simpan Kategori</button>
      </div>
    </form>
  </div>
@endsection
