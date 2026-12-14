@extends('layouts.public')

@section('title', $article->title . ' — ' . ($siteSetting->site_name ?? "Roti'O"))

@section('content')
  <section class="page-hero">
    <div class="hero-bg-pattern" aria-hidden="true"></div>
    <div class="container" style="position: relative; max-width: 880px;">
      <div style="display: flex; align-items: center; gap: 0.75rem; flex-wrap: wrap; margin-bottom: 0.85rem;">
        <a href="{{ route('news.index', ['kategori' => $article->category?->slug]) }}" class="news-cat-badge" style="text-decoration: none;">
          {{ $article->category?->name }}
        </a>
        <span style="font-size: 0.88rem; color: var(--text-muted); font-weight: 600;">
          {{ $article->published_at?->translatedFormat('d F Y') }}
          @if($article->author)
            • Oleh {{ $article->author->name }}
          @endif
        </span>
      </div>
      <h1>{{ $article->title }}</h1>
      @if($article->excerpt)
        <p>{{ $article->excerpt }}</p>
      @endif
    </div>
  </section>

  <section class="section">
    <div class="container" style="max-width: 880px;">
      @if($article->thumbnail_url)
        <div style="background: var(--cream-100); border: 1.5px solid var(--border-warm); border-radius: var(--radius-lg); overflow: hidden; margin-bottom: 2rem; text-align: center;">
          <img src="{{ $article->thumbnail_url }}" alt="{{ $article->title }}" style="max-height: 440px; width: 100%; object-fit: contain; margin-inline: auto;" />
        </div>
      @endif

      <article style="background: #ffffff; border: 1.5px solid var(--border-warm); border-radius: var(--radius-lg); padding: 2rem; box-shadow: var(--shadow-sm); display: grid; gap: 1rem; font-size: 1.03rem; color: var(--text-main);">
        @foreach(preg_split('/\r\n|\r|\n/', (string) $article->content) as $paragraph)
          @if(trim($paragraph) !== '')
            <p style="margin: 0;">{{ trim($paragraph) }}</p>
          @endif
        @endforeach
      </article>

      <div style="margin-top: 2rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
        <a href="{{ route('news.index') }}" class="btn btn-outline">&larr; Kembali ke Daftar Berita</a>
        <a href="{{ route('contact.index') }}" class="btn btn-primary">Hubungi Tim Roti'O</a>
      </div>

      @if($relatedNews->isNotEmpty())
        <div style="margin-top: 4rem;">
          <span class="section-eyebrow">Berita Terkait</span>
          <h2 class="section-title" style="font-size: 1.6rem;">Artikel Lainnya di Kategori Ini</h2>
          <div class="news-grid">
            @foreach($relatedNews as $related)
              <article class="news-card">
                <div class="news-body">
                  <div class="news-meta">
                    <span class="news-cat-badge">{{ $related->category?->name }}</span>
                    <span>{{ $related->published_at?->translatedFormat('d M Y') }}</span>
                  </div>
                  <h3 class="news-title" style="font-size: 1.05rem;">
                    <a href="{{ route('news.show', $related->slug) }}">{{ $related->title }}</a>
                  </h3>
                  <a href="{{ route('news.show', $related->slug) }}" class="news-read-more">Baca &rarr;</a>
                </div>
              </article>
            @endforeach
          </div>
        </div>
      @endif
    </div>
  </section>
@endsection
