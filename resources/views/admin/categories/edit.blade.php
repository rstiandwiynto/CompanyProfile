@extends('layouts.admin')

@section('title', 'Edit Kategori')
@section('page_title', 'Edit Kategori Berita')

@section('topbar_actions')
  <a href="{{ route('admin.categories.index') }}" class="btn btn-outline">&larr; Kembali</a>
@endsection

@section('content')
  <div class="panel-card" style="max-width: 680px;">
    <form method="POST" action="{{ route('admin.categories.update', $category) }}" class="admin-form">
      @csrf
      @method('PUT')
      <div class="form-group">
        <label for="name">Nama Kategori *</label>
        <input id="name" type="text" name="name" value="{{ old('name', $category->name) }}" required />
        @error('name')<small class="field-error">{{ $message }}</small>@enderror
      </div>

      <div class="form-group">
        <label for="slug">Slug URL</label>
        <input id="slug" type="text" name="slug" value="{{ old('slug', $category->slug) }}" />
        @error('slug')<small class="field-error">{{ $message }}</small>@enderror
      </div>

      <div class="form-group">
        <label for="description">Deskripsi</label>
        <textarea id="description" name="description" rows="3">{{ old('description', $category->description) }}</textarea>
        @error('description')<small class="field-error">{{ $message }}</small>@enderror
      </div>

      <div>
        <button type="submit" class="btn btn-primary">Perbarui Kategori</button>
      </div>
    </form>
  </div>
@endsection
