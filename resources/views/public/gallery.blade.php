@extends('layouts.public')

@section('title', 'Galeri Foto & Video — ' . ($siteSetting->site_name ?? "Roti'O"))

@section('content')
  <section class="page-hero">
    <div class="hero-bg-pattern" aria-hidden="true"></div>
    <div class="container" style="position: relative;">
      <span class="section-eyebrow">Dokumentasi Visual</span>
      <h1>Galeri Foto &amp; Video Roti'O</h1>
      <p>Kumpulan foto produk unggulan, identitas gerai, serta video perjalanan hangat PT Sebastian Citra Indonesia.</p>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <div class="category-tabs">
        <a href="{{ route('gallery.index') }}" class="tab-btn {{ $activeType === '' ? 'active' : '' }}">Semua Media</a>
        <a href="{{ route('gallery.index', ['tipe' => 'photo']) }}" class="tab-btn {{ $activeType === 'photo' ? 'active' : '' }}">Foto</a>
        <a href="{{ route('gallery.index', ['tipe' => 'video']) }}" class="tab-btn {{ $activeType === 'video' ? 'active' : '' }}">Video</a>
      </div>

      @if($galleries->isNotEmpty())
        <div class="gallery-grid">
          @foreach($galleries as $item)
            <article class="gallery-card">
              <div class="gallery-media">
                <span class="gallery-type-pill">{{ $item->isVideo() ? 'Video' : 'Foto' }}</span>
                @if($item->isVideo())
                  <video controls preload="metadata">
                    <source src="{{ $item->file_url }}" type="video/mp4" />
                    Browser Anda tidak mendukung pemutaran video.
                  </video>
                @else
                  <img
                    src="{{ $item->file_url }}"
                    alt="{{ $item->title }}"
                    loading="lazy"
                    data-gallery-preview="{{ $item->file_url }}"
                    data-gallery-title="{{ $item->title }}"
                    data-gallery-desc="{{ $item->description }}"
                  />
                @endif
              </div>
              <div class="gallery-body">
                <h3>{{ $item->title }}</h3>
                <p>{{ $item->description }}</p>
              </div>
            </article>
          @endforeach
        </div>

        <div class="pagination-wrapper">
          {{ $galleries->links() }}
        </div>
      @else
        <div class="empty-state">
          <p>Belum ada foto atau video yang tersedia untuk kategori ini.</p>
          <a href="{{ route('gallery.index') }}" class="btn btn-outline btn-sm">Lihat Semua Galeri</a>
        </div>
      @endif
    </div>
  </section>
@endsection
