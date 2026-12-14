@extends('layouts.admin')

@section('title', 'Galeri Foto & Video')
@section('page_title', 'Manajemen Galeri Foto & Video')

@section('topbar_actions')
  <a href="{{ route('admin.gallery.create') }}" class="btn btn-primary">+ Tambah Media</a>
@endsection

@section('content')
  <div class="panel-card">
    <div class="panel-header">
      <form method="GET" action="{{ route('admin.gallery.index') }}" class="filter-bar">
        <select name="type">
          <option value="">Semua Tipe Media</option>
          <option value="photo" {{ $activeType === 'photo' ? 'selected' : '' }}>Foto</option>
          <option value="video" {{ $activeType === 'video' ? 'selected' : '' }}>Video</option>
        </select>
        <button type="submit" class="btn btn-dark btn-sm">Filter</button>
        @if($activeType !== '')
          <a href="{{ route('admin.gallery.index') }}" class="btn btn-outline btn-sm">Reset</a>
        @endif
      </form>
    </div>

    <div class="table-wrap">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Pratinjau</th>
            <th>Judul Media</th>
            <th>Tipe</th>
            <th>Unggulan</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($galleries as $item)
            <tr>
              <td>
                @if($item->isVideo())
                  <video width="96" height="58" muted style="border-radius: 8px; background: #000; object-fit: cover;">
                    <source src="{{ $item->file_url }}" type="video/mp4" />
                  </video>
                @else
                  <img src="{{ $item->file_url }}" alt="{{ $item->title }}" class="thumb-preview" />
                @endif
              </td>
              <td>
                <strong>{{ $item->title }}</strong>
                <div class="form-hint">{{ \Illuminate\Support\Str::limit($item->description, 60) }}</div>
              </td>
              <td>
                <span class="status-pill {{ $item->isVideo() ? 'status-draft' : 'status-published' }}">
                  {{ $item->isVideo() ? 'Video' : 'Foto' }}
                </span>
              </td>
              <td>{{ $item->is_featured ? 'Ya (Homepage)' : 'Reguler' }}</td>
              <td style="white-space: nowrap;">
                <a href="{{ route('admin.gallery.edit', $item) }}" class="btn btn-outline btn-sm">Edit</a>
                <form method="POST" action="{{ route('admin.gallery.destroy', $item) }}" style="display: inline;" onsubmit="return confirm('Hapus item galeri ini?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="5">Belum ada item galeri.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="pagination-wrapper">
      {{ $galleries->links() }}
    </div>
  </div>
@endsection
