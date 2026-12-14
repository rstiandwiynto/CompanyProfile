@extends('layouts.public')

@section('title', 'Berita & Artikel — ' . ($siteSetting->site_name ?? "Roti'O"))

@section('content')
  <section class="page-hero">
    <div class="hero-bg-pattern" aria-hidden="true"></div>
    <div class="container" style="position: relative;">
      <span class="section-eyebrow">Kabar &amp; Publikasi Resmi</span>
      <h1>Berita &amp; Artikel Roti'O</h1>
      <p>Temukan kabar peluncuran menu, pembukaan gerai baru, promo spesial, serta kegiatan PT Sebastian Citra Indonesia.</p>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <div class="section-header-row" style="margin-bottom: 1.5rem;">
        <div class="category-tabs" style="margin-bottom: 0;">
          <a href="{{ route('news.index', array_filter(['q' => $activeSearch])) }}" class="tab-btn {{ $activeCategory === '' ? 'active' : '' }}">
            Semua Kategori
          </a>
          @foreach($categories as $category)
            <a
              href="{{ route('news.index', array_filter(['kategori' => $category->slug, 'q' => $activeSearch])) }}"
              class="tab-btn {{ $activeCategory === $category->slug ? 'active' : '' }}"
            >
              {{ $category->name }} ({{ $category->news_count }})
            </a>
          @endforeach
        </div>

        <form method="GET" action="{{ route('news.index') }}" class="menu-search-box">
          @if($activeCategory !== '')
            <input type="hidden" name="kategori" value="{{ $activeCategory }}" />
          @endif
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
          <input type="search" name="q" value="{{ $activeSearch }}" placeholder="Cari judul atau kata kunci berita..." aria-label="Cari berita" />
          <button type="submit" class="btn btn-primary btn-sm">Cari</button>
        </form>
      </div>

      @if($newsList->isNotEmpty())
        <div class="news-grid">
          @foreach($newsList as $article)
            <article class="news-card">
              <div class="news-thumb">
                @if($article->thumbnail_url)
                  <img src="{{ $article->thumbnail_url }}" alt="{{ $article->title }}" loading="lazy" />
                @else
                  <div class="news-thumb-fallback">{{ $article->category?->name ?? "Roti'O" }}</div>
                @endif
              </div>
              <div class="news-body">
                <div class="news-meta">
                  <span class="news-cat-badge">{{ $article->category?->name }}</span>
                  <span>{{ $article->published_at?->translatedFormat('d M Y') }}</span>
                </div>
                <h2 class="news-title">
                  <a href="{{ route('news.show', $article->slug) }}">{{ $article->title }}</a>
                </h2>
                <p class="news-excerpt">{{ \Illuminate\Support\Str::limit($article->excerpt ?: strip_tags($article->content), 120) }}</p>
                <a href="{{ route('news.show', $article->slug) }}" class="news-read-more">Baca selengkapnya &rarr;</a>
              </div>
            </article>
          @endforeach
        </div>

        <div class="pagination-wrapper">
          {{ $newsList->links() }}
        </div>
      @else
        <div class="empty-state">
          <p>Tidak ditemukan berita yang sesuai dengan pencarian Anda.</p>
          <a href="{{ route('news.index') }}" class="btn btn-outline btn-sm">Tampilkan Semua Berita</a>
        </div>
      @endif
    </div>
  </section>
@endsection
