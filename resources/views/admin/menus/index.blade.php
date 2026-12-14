@extends('layouts.admin')

@section('title', 'Manajemen Menu & Produk')
@section('page_title', 'Manajemen Menu & Produk Roti\'O')

@section('topbar_actions')
  <a href="{{ route('admin.menus.create') }}" class="btn btn-primary">+ Tambah Menu Baru</a>
@endsection

@section('content')
  <div class="panel-card">
    <div class="panel-header">
      <form method="GET" action="{{ route('admin.menus.index') }}" class="filter-bar">
        <input type="search" name="q" value="{{ $activeSearch }}" placeholder="Cari nama menu..." />
        <select name="category">
          <option value="">Semua Kategori</option>
          @foreach($categories as $key => $label)
            <option value="{{ $key }}" {{ $activeCategory === $key ? 'selected' : '' }}>{{ $label }}</option>
          @endforeach
        </select>
        <button type="submit" class="btn btn-dark btn-sm">Filter</button>
        @if($activeSearch !== '' || $activeCategory !== '')
          <a href="{{ route('admin.menus.index') }}" class="btn btn-outline btn-sm">Reset</a>
        @endif
      </form>
    </div>

    <div class="table-wrap">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Gambar</th>
            <th>Nama Menu</th>
            <th>Kategori</th>
            <th>Harga</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($menus as $menu)
            <tr>
              <td>
                @if($menu->image_url)
                  <img src="{{ $menu->image_url }}" alt="{{ $menu->name }}" class="thumb-preview" style="object-fit: contain;" />
                @else
                  <span class="form-hint">Ilustrasi ({{ $menu->art_type }})</span>
                @endif
              </td>
              <td>
                <strong>{{ $menu->name }}</strong>
                @if($menu->badge)
                  <div class="form-hint">Badge: {{ $menu->badge }}</div>
                @endif
              </td>
              <td>{{ $menu->category_label }}</td>
              <td><strong>Rp {{ number_format($menu->price, 0, ',', '.') }}</strong></td>
              <td>
                <span class="status-pill {{ $menu->is_active ? 'status-published' : 'status-draft' }}">
                  {{ $menu->is_active ? 'Aktif' : 'Disembunyikan' }}
                </span>
              </td>
              <td style="white-space: nowrap;">
                <a href="{{ route('admin.menus.edit', $menu) }}" class="btn btn-outline btn-sm">Edit</a>
                <form method="POST" action="{{ route('admin.menus.destroy', $menu) }}" style="display: inline;" onsubmit="return confirm('Hapus menu ini?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="6">Belum ada item menu ditemukan.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="pagination-wrapper">
      {{ $menus->links() }}
    </div>
  </div>
@endsection
