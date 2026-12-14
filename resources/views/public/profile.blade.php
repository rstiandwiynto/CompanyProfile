@extends('layouts.public')

@section('title', 'Profil Perusahaan — ' . ($siteSetting->site_name ?? "Roti'O"))

@section('content')
  <section class="page-hero">
    <div class="hero-bg-pattern" aria-hidden="true"></div>
    <div class="container" style="position: relative;">
      <span class="section-eyebrow">Profil Perusahaan</span>
      <h1>{{ $profile->company_name }}</h1>
      <p>{{ $profile->tagline }} — Berdiri sejak {{ $profile->established_date ?? '23 Mei 2012' }} oleh {{ $profile->founder ?? 'Rifqy Muhammed' }}.</p>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <div class="profile-cards-grid">
        <article class="profile-card">
          <span class="section-eyebrow">01 • Tujuan</span>
          <h2>Tujuan Perusahaan</h2>
          <p style="color: var(--text-muted); margin: 0;">{{ $profile->purpose }}</p>
        </article>

        <article class="profile-card" style="background: linear-gradient(160deg, var(--coffee-900) 0%, var(--coffee-950) 100%); color: var(--cream-50); border-color: var(--coffee-950);">
          <span class="section-eyebrow" style="color: var(--gold-400);">02 • Visi</span>
          <h2 style="color: #ffffff;">Visi Perusahaan</h2>
          <p style="color: var(--cream-200); margin: 0;">{{ $profile->vision }}</p>
        </article>

        <article class="profile-card">
          <span class="section-eyebrow">03 • Skala Bisnis</span>
          <h2>Jangkauan Nasional</h2>
          <div style="display: grid; gap: 0.75rem; margin-top: 0.5rem;">
            <div>
              <strong style="font-family: var(--font-display); font-size: 1.5rem; color: var(--coffee-900);">{{ $profile->outlets_count ?? '700+' }}</strong>
              <span style="display: block; font-size: 0.85rem; color: var(--text-muted);">Gerai di Seluruh Indonesia</span>
            </div>
            <div>
              <strong style="font-family: var(--font-display); font-size: 1.5rem; color: var(--coffee-900);">{{ $profile->cities_count ?? '110+' }}</strong>
              <span style="display: block; font-size: 0.85rem; color: var(--text-muted);">Kota &amp; Titik Transit Publik</span>
            </div>
            <div>
              <strong style="font-family: var(--font-display); font-size: 1.5rem; color: var(--coffee-900);">{{ $profile->employees_count ?? '2.000+' }}</strong>
              <span style="display: block; font-size: 0.85rem; color: var(--text-muted);">Karyawan Profesional</span>
            </div>
          </div>
        </article>
      </div>

      <div class="identity-grid" style="align-items: start;">
        <article class="profile-card">
          <span class="section-eyebrow">04 • Misi Kami</span>
          <h2>Misi Perusahaan</h2>
          <ol class="mission-list">
            @foreach($profile->missionList() as $missionItem)
              <li>{{ $missionItem }}</li>
            @endforeach
          </ol>
        </article>

        <article class="profile-card">
          <span class="section-eyebrow">05 • Perjalanan Brand</span>
          <h2>Sejarah Singkat Roti'O</h2>
          <div style="color: var(--text-muted); display: grid; gap: 1rem;">
            @foreach(preg_split('/\r\n\r\n|\n\n/', (string) $profile->history) as $paragraph)
              @if(trim($paragraph) !== '')
                <p style="margin: 0;">{{ trim($paragraph) }}</p>
              @endif
            @endforeach
          </div>
        </article>
      </div>
    </div>
  </section>
@endsection
