@extends('layouts.admin')

@section('title', 'Edit Menu')
@section('page_title', 'Edit Menu & Produk')

@section('topbar_actions')
  <a href="{{ route('admin.menus.index') }}" class="btn btn-outline">&larr; Kembali</a>
@endsection

@section('content')
  <div class="panel-card">
    <form method="POST" action="{{ route('admin.menus.update', $menu) }}" enctype="multipart/form-data" class="admin-form">
      @csrf
      @method('PUT')

      <div class="form-grid-2">
        <div class="form-group">
          <label for="name">Nama Menu / Produk *</label>
          <input id="name" type="text" name="name" value="{{ old('name', $menu->name) }}" required />
          @error('name')<small class="field-error">{{ $message }}</small>@enderror
        </div>

        <div class="form-group">
          <label for="category">Kategori Menu *</label>
          <select id="category" name="category" required>
            @foreach($categories as $key => $label)
              <option value="{{ $key }}" {{ old('category', $menu->category) === $key ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
          </select>
          @error('category')<small class="field-error">{{ $message }}</small>@enderror
        </div>
      </div>

      <div class="form-grid-2">
        <div class="form-group">
          <label for="price">Harga (Rupiah) *</label>
          <input id="price" type="text" name="price" value="{{ old('price', $menu->price) }}" required />
          @error('price')<small class="field-error">{{ $message }}</small>@enderror
        </div>

        <div class="form-group">
          <label for="badge">Label Badge (Opsional)</label>
          <input id="badge" type="text" name="badge" value="{{ old('badge', $menu->badge) }}" />
          @error('badge')<small class="field-error">{{ $message }}</small>@enderror
        </div>
      </div>

      <div class="form-grid-2">
        <div class="form-group">
          <label for="image">Ganti Foto Produk (JPG, PNG, WEBP • Maks 2 MB)</label>
          @if($menu->image_url)
            <div style="margin-bottom: 0.45rem;">
              <img src="{{ $menu->image_url }}" alt="{{ $menu->name }}" class="thumb-preview" style="width: 120px; height: 96px; object-fit: contain;" />
            </div>
          @endif
          <input id="image" type="file" name="image" accept="image/jpeg,image/png,image/webp" />
          @error('image')<small class="field-error">{{ $message }}</small>@enderror
        </div>

        <div class="form-group">
          <label for="art_type">Ilustrasi Cadangan (Jika Tanpa Foto)</label>
          <select id="art_type" name="art_type">
            @foreach($artTypes as $key => $label)
              <option value="{{ $key }}" {{ old('art_type', $menu->art_type) === $key ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
          </select>
        </div>
      </div>

      <div class="form-group">
        <label for="description">Deskripsi Produk *</label>
        <textarea id="description" name="description" rows="3" required>{{ old('description', $menu->description) }}</textarea>
        @error('description')<small class="field-error">{{ $message }}</small>@enderror
      </div>

      <div class="form-grid-2">
        <div class="form-group">
          <label for="aroma">Catatan Aroma (Modal Detail)</label>
          <input id="aroma" type="text" name="aroma" value="{{ old('aroma', $menu->aroma) }}" />
        </div>
        <div class="form-group">
          <label for="texture">Catatan Tekstur (Modal Detail)</label>
          <input id="texture" type="text" name="texture" value="{{ old('texture', $menu->texture) }}" />
        </div>
      </div>

      <div class="form-grid-2">
        <div class="form-group">
          <label for="pairing">Rekomendasi Pairing</label>
          <input id="pairing" type="text" name="pairing" value="{{ old('pairing', $menu->pairing) }}" />
        </div>
        <div class="form-group">
          <label for="sort_order">Urutan Tampil</label>
          <input id="sort_order" type="text" name="sort_order" value="{{ old('sort_order', $menu->sort_order) }}" />
        </div>
      </div>

      <div style="display: flex; gap: 1.5rem; flex-wrap: wrap;">
        <label style="display: flex; align-items: center; gap: 0.5rem; font-weight: 700; font-size: 0.9rem;">
          <input type="checkbox" name="is_hot" value="1" {{ old('is_hot', $menu->is_hot) ? 'checked' : '' }} />
          <span>Sorot Badge Emas (Unggulan)</span>
        </label>
        <label style="display: flex; align-items: center; gap: 0.5rem; font-weight: 700; font-size: 0.9rem;">
          <input type="checkbox" name="is_active" value="1" {{ old('is_active', $menu->is_active) ? 'checked' : '' }} />
          <span>Tampilkan di Website Publik</span>
        </label>
      </div>

      <div>
        <button type="submit" class="btn btn-primary">Perbarui Menu</button>
      </div>
    </form>
  </div>
@endsection
