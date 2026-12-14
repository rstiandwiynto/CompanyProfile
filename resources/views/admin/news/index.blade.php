@extends('layouts.admin')

@section('title', 'Manajemen Berita')
@section('page_title', 'Manajemen Berita & Artikel')

@section('topbar_actions')
  <a href="{{ route('admin.news.create') }}" class="btn btn-primary">+ Tulis Berita</a>
@endsection

@section('content')
  <div class="panel-card">
    <div class="panel-header">
      <form method="GET" action="{{ route('admin.news.index') }}" class="filter-bar">
        <input type="search" name="q" value="{{ $activeSearch }}" placeholder="Cari judul berita..." />
        <select name="status">
          <option value="">Semua Status</option>
          <option value="published" {{ $activeStatus === 'published' ? 'selected' : '' }}>Published</option>
          <option value="draft" {{ $activeStatus === 'draft' ? 'selected' : '' }}>Draft</option>
        </select>
        <button type="submit" class="btn btn-dark btn-sm">Filter</button>
        @if($activeSearch !== '' || $activeStatus !== '')
          <a href="{{ route('admin.news.index') }}" class="btn btn-outline btn-sm">Reset</a>
        @endif
      </form>
    </div>

    <div class="table-wrap">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Thumbnail</th>
            <th>Judul &amp; Slug</th>
            <th>Kategori</th>
            <th>Penulis</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($newsList as $article)
            <tr>
              <td>
                @if($article->thumbnail_url)
                  <img src="{{ $article->thumbnail_url }}" alt="{{ $article->title }}" class="thumb-preview" />
                @else
                  <span class="form-hint">Tanpa gambar</span>
                @endif
              </td>
              <td>
                <strong>{{ $article->title }}</strong>
                <div class="form-hint">/berita/{{ $article->slug }}</div>
              </td>
              <td>{{ $article->category?->name }}</td>
              <td>{{ $article->author?->name ?? '-' }}</td>
              <td>
                <span class="status-pill status-{{ $article->status }}">
                  {{ ucfirst($article->status) }}
                </span>
              </td>
              <td style="white-space: nowrap;">
                <a href="{{ route('admin.news.edit', $article) }}" class="btn btn-outline btn-sm">Edit</a>
                <form method="POST" action="{{ route('admin.news.destroy', $article) }}" style="display: inline;" onsubmit="return confirm('Hapus berita ini?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="6">Belum ada berita ditemukan.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="pagination-wrapper">
      {{ $newsList->links() }}
    </div>
  </div>
@endsection
