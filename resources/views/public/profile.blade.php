@extends('layouts.public')

@section('title', 'Profil Perusahaan — ' . ($siteSetting->site_name ?? "Roti'O"))

@section('content')
  <section class="page-hero">
    <div class="container">
      <span class="section-eyebrow eyebrow-gold">Profil Perusahaan</span>
      <h1>{{ $profile->company_name }}</h1>
      <p>{{ $profile->tagline }} — Menghadirkan kehangatan roti kopi berkualitas di seluruh penjuru Indonesia.</p>
    </div>
  </section>

  <!-- Full-Bleed Split Editorial Section: Visi & Tujuan (Logo + Warm Solid Color) -->
  <section class="editorial-split">
    <div class="editorial-split-visual">
      <img
        src="{{ $siteSetting?->logo_url ?? asset('assets/images/logo.png') }}"
        alt="Logo {{ $siteSetting->site_name ?? "Roti'O" }}"
        class="editorial-logo-showcase"
      />
    </div>

    <div class="editorial-split-copy">
      <div class="editorial-copy-inner">
        <span class="section-eyebrow eyebrow-gold">Visi &amp; Tujuan Perusahaan</span>
        <h2 class="section-title title-light">Bukan Sekadar Roti Hangat Biasa.</h2>
        <p class="editorial-lead">{{ $profile->vision }}</p>
        <p class="editorial-body">{{ $profile->purpose }}</p>

        <a href="{{ route('contact.index') }}" class="btn btn-primary btn-lg">
          <span>Hubungi Kami</span>
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
        </a>
      </div>
    </div>
  </section>

  <!-- Open Typographic Metrics Strip (Zero Card Clutter) -->
  <section class="editorial-metrics-band">
    <div class="container">
      <div class="editorial-metrics-row">
        <div class="editorial-metric">
          <strong>{{ $profile->outlets_count ?? '700+' }}</strong>
          <span>Gerai di Seluruh Indonesia</span>
          <a href="{{ route('home') }}#gerai">Lihat peta sebaran &rarr;</a>
        </div>

        <div class="editorial-metric-divider" aria-hidden="true"></div>

        <div class="editorial-metric">
          <strong>{{ $profile->cities_count ?? '110+' }}</strong>
          <span>Kota &amp; Titik Transit</span>
          <a href="{{ route('news.index') }}">Kabar ekspansi gerai &rarr;</a>
        </div>

        <div class="editorial-metric-divider" aria-hidden="true"></div>

        <div class="editorial-metric">
          <strong>{{ $profile->employees_count ?? '2.000+' }}</strong>
          <span>Karyawan Profesional</span>
          <a href="{{ route('contact.index') }}">Info kemitraan &rarr;</a>
        </div>
      </div>
    </div>
  </section>

  <!-- Open Editorial Layout: Misi & Sejarah (No Boxed Cards) -->
  <section class="section editorial-narrative-section">
    <div class="container">
      <div class="editorial-narrative-grid">
        <div class="editorial-col-mission">
          <span class="section-eyebrow">Komitmen Kami</span>
          <h2 class="section-title">Misi Perusahaan</h2>
          <ol class="editorial-mission-list">
            @foreach($profile->missionList() as $missionItem)
              <li>
                <span class="mission-num">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                <p>{{ $missionItem }}</p>
              </li>
            @endforeach
          </ol>
        </div>

        <div class="editorial-col-history">
          <span class="section-eyebrow">Perjalanan Brand</span>
          <h2 class="section-title">Sejarah Singkat Roti'O</h2>
          <div class="editorial-history-text">
            @foreach(preg_split('/\r\n\r\n|\n\n/', (string) $profile->history) as $paragraph)
              @if(trim($paragraph) !== '')
                <p>{{ trim($paragraph) }}</p>
              @endif
            @endforeach
          </div>

          @if($profile->founder)
            <div class="editorial-founder-note">
              <span>Didirikan oleh</span>
              <strong>{{ $profile->founder }}</strong>
            </div>
          @endif

          <div class="editorial-history-cta">
            <a href="{{ route('gallery.index') }}" class="btn btn-dark">Jelajahi Galeri Kami &rarr;</a>
            <a href="{{ route('news.index') }}" class="btn btn-outline">Baca Berita Terbaru</a>
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection
