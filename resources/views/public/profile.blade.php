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

  <!-- Asymmetric Feature Block (Inspired by "Not just any chips") -->
  <section class="section">
    <div class="container">
      <div class="asymmetric-feature">
        <div class="asymmetric-media">
          <div class="collage-grid">
            <div class="collage-tile tile-gold">
              <img src="{{ asset('assets/images/ROTIO ORIGINAL.png') }}" alt="Roti'O Signature Coffee Bun" />
            </div>
            <div class="collage-tile tile-cream">
              <img src="{{ asset('assets/images/MARTABAK CROISSANT.png') }}" alt="Martabak Croissant Roti'O" />
            </div>
            <div class="collage-tile tile-cream">
              <img src="{{ asset('assets/images/ICE LYCHEE TEA.png') }}" alt="Ice Lychee Tea Roti'O" />
            </div>
            <div class="collage-tile tile-warm">
              <img src="{{ asset('assets/images/CHCOCOLATE BROWN SUGAR.png') }}" alt="Chocolate Brown Sugar Roti'O" />
            </div>
          </div>
        </div>

        <div class="asymmetric-content-block">
          <span class="section-eyebrow eyebrow-gold">Visi &amp; Tujuan Perusahaan</span>
          <h2 class="section-title title-light">Bukan Sekadar Roti Hangat Biasa.</h2>
          <p class="asymmetric-lead">{{ $profile->vision }}</p>
          <p class="asymmetric-subtext">{{ $profile->purpose }}</p>

          <a href="{{ route('contact.index') }}" class="btn btn-primary btn-lg">
            <span>Hubungi Kami</span>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- Vertical Story Cards (Inspired by "Taste the good stuff") -->
  <section class="section section-cream-band">
    <div class="container">
      <div class="section-header-row">
        <div>
          <span class="section-eyebrow">Skala &amp; Jangkauan</span>
          <h2 class="section-title">Tumbuh Bersama Pelanggan Indonesia.</h2>
        </div>
        <a href="{{ route('gallery.index') }}" class="btn btn-outline">Lihat Galeri &rarr;</a>
      </div>

      <div class="story-cards-grid">
        <article class="story-card">
          <div class="story-card-photo photo-cream">
            <img src="{{ asset('assets/images/ROTIO ORIGINAL.png') }}" alt="Gerai Roti'O di Indonesia" loading="lazy" />
          </div>
          <div class="story-card-overlay overlay-coffee">
            <strong class="story-stat">{{ $profile->outlets_count ?? '700+' }}</strong>
            <span class="story-label">Gerai di Indonesia</span>
            <a href="{{ route('home') }}#gerai" class="story-pill-btn">Lihat Peta &rarr;</a>
          </div>
        </article>

        <article class="story-card">
          <div class="story-card-photo photo-gold">
            <img src="{{ asset("assets/images/CROMBO'O.png") }}" alt="Jangkauan Kota Roti'O" loading="lazy" />
          </div>
          <div class="story-card-overlay overlay-caramel">
            <strong class="story-stat">{{ $profile->cities_count ?? '110+' }}</strong>
            <span class="story-label">Kota &amp; Titik Transit</span>
            <a href="{{ route('news.index') }}" class="story-pill-btn">Kabar Gerai &rarr;</a>
          </div>
        </article>

        <article class="story-card">
          <div class="story-card-photo photo-warm">
            <img src="{{ asset('assets/images/BUTTERSCOTCH LATTE.png') }}" alt="Tim Roti'O Profesional" loading="lazy" />
          </div>
          <div class="story-card-overlay overlay-espresso">
            <strong class="story-stat">{{ $profile->employees_count ?? '2.000+' }}</strong>
            <span class="story-label">Karyawan Profesional</span>
            <a href="{{ route('contact.index') }}" class="story-pill-btn">Kemitraan &rarr;</a>
          </div>
        </article>
      </div>
    </div>
  </section>

  <!-- Asymmetric Misi & Sejarah Block -->
  <section class="section">
    <div class="container">
      <div class="profile-story-split">
        <article class="profile-story-light">
          <span class="section-eyebrow">Komitmen Kami</span>
          <h2 class="section-title">Misi Perusahaan</h2>
          <ol class="mission-list mission-list-styled">
            @foreach($profile->missionList() as $missionItem)
              <li>{{ $missionItem }}</li>
            @endforeach
          </ol>
        </article>

        <article class="profile-story-solid">
          <span class="section-eyebrow eyebrow-gold">Perjalanan Brand</span>
          <h2 class="section-title title-light">Sejarah Singkat Roti'O</h2>
          <div class="profile-history-copy">
            @foreach(preg_split('/\r\n\r\n|\n\n/', (string) $profile->history) as $paragraph)
              @if(trim($paragraph) !== '')
                <p>{{ trim($paragraph) }}</p>
              @endif
            @endforeach
          </div>
          @if($profile->founder)
            <div class="profile-founder-badge">
              <span>Didirikan oleh</span>
              <strong>{{ $profile->founder }}</strong>
            </div>
          @endif
        </article>
      </div>
    </div>
  </section>
@endsection
