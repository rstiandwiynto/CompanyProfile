@extends('layouts.admin')

@section('title', 'Kategori Berita')
@section('page_title', 'Manajemen Kategori Berita')

@section('topbar_actions')
  <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">+ Tambah Kategori</a>
@endsection

@section('content')
  <div class="panel-card">
    <div class="table-wrap">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Nama Kategori</th>
            <th>Slug URL</th>
            <th>Jumlah Berita</th>
            <th>Deskripsi</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($categories as $category)
            <tr>
              <td><strong>{{ $category->name }}</strong></td>
              <td><code>{{ $category->slug }}</code></td>
              <td>{{ $category->news_count }} berita</td>
              <td>{{ \Illuminate\Support\Str::limit($category->description, 60) }}</td>
              <td style="white-space: nowrap;">
                <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-outline btn-sm">Edit</a>
                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" style="display: inline;" onsubmit="return confirm('Hapus kategori ini?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="5">Belum ada kategori berita.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="pagination-wrapper">
      {{ $categories->links() }}
    </div>
  </div>
@endsection
