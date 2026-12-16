@extends('layouts.admin')

@section('title', 'Dashboard Statistik')
@section('page_title', 'Dashboard Statistik Website')

@section('topbar_actions')
  <a href="{{ route('admin.news.create') }}" class="btn btn-primary">+ Tulis Berita Baru</a>
@endsection

@section('content')
  <div class="stats-grid">
    <div class="stat-card">
      <span>Berita Published</span>
      <strong>{{ $stats['published_news'] }}</strong>
      <small>{{ $stats['draft_news'] }} artikel berstatus Draft</small>
    </div>
    <div class="stat-card">
      <span>Kategori Berita</span>
      <strong>{{ $stats['categories'] }}</strong>
      <small>Pengelompokan topik aktif</small>
    </div>
    <div class="stat-card">
      <span>Menu &amp; Produk</span>
      <strong>{{ $stats['active_menus'] }}</strong>
      <small>{{ $stats['total_menus'] }} total item katalog</small>
    </div>
    <div class="stat-card">
      <span>Galeri Foto &amp; Video</span>
      <strong>{{ $stats['photos'] + $stats['videos'] }}</strong>
      <small>{{ $stats['photos'] }} Foto • {{ $stats['videos'] }} Video</small>
    </div>
    @if(auth()->user()->isAdmin())
      <div class="stat-card">
        <span>Pesan Pengunjung</span>
        <strong>{{ $stats['total_messages'] }}</strong>
        <small>{{ $stats['unread_messages'] }} pesan belum dibaca</small>
      </div>
      <div class="stat-card">
        <span>Pengguna Terdaftar</span>
        <strong>{{ $stats['users'] }}</strong>
        <small>Hak akses Admin &amp; Editor</small>
      </div>
    @endif
  </div>

  <div class="dashboard-split" @if(! auth()->user()->isAdmin()) style="grid-template-columns: 1fr;" @endif>
    <section class="panel-card">
      <div class="panel-header">
        <h2>Berita Terbaru</h2>
        <a href="{{ route('admin.news.index') }}" class="btn btn-outline btn-sm">Kelola Semua</a>
      </div>

      <div class="table-wrap">
        <table class="admin-table">
          <thead>
            <tr>
              <th>Judul</th>
              <th>Kategori</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            @forelse($latestNews as $item)
              <tr>
                <td>
                  <a href="{{ route('admin.news.edit', $item) }}" style="font-weight: 700; text-decoration: none;">
                    {{ \Illuminate\Support\Str::limit($item->title, 42) }}
                  </a>
                </td>
                <td>{{ $item->category?->name }}</td>
                <td>
                  <span class="status-pill status-{{ $item->status }}">
                    {{ ucfirst($item->status) }}
                  </span>
                </td>
              </tr>
            @empty
              <tr><td colspan="3">Belum ada berita.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </section>

    @if(auth()->user()->isAdmin())
      <section class="panel-card">
        <div class="panel-header">
          <h2>Pesan Pengunjung Terbaru</h2>
          <a href="{{ route('admin.messages.index') }}" class="btn btn-outline btn-sm">Lihat Semua</a>
        </div>

        <div class="table-wrap">
          <table class="admin-table">
            <thead>
              <tr>
                <th>Pengirim</th>
                <th>Subjek</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              @forelse($recentMessages as $msg)
                <tr>
                  <td>
                    <a href="{{ route('admin.messages.show', $msg) }}" style="font-weight: 700; text-decoration: none;">
                      {{ $msg->name }}
                    </a>
                  </td>
                  <td>{{ \Illuminate\Support\Str::limit($msg->subject, 34) }}</td>
                  <td>
                    <span class="status-pill {{ $msg->is_read ? 'status-read' : 'status-unread' }}">
                      {{ $msg->is_read ? 'Dibaca' : 'Baru' }}
                    </span>
                  </td>
                </tr>
              @empty
                <tr><td colspan="3">Belum ada pesan masuk.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </section>
    @endif
  </div>
@endsection
