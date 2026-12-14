@extends('layouts.public')

@section('title', 'Kontak & Media Sosial — ' . ($siteSetting->site_name ?? "Roti'O"))

@section('content')
  <section class="page-hero">
    <div class="hero-bg-pattern" aria-hidden="true"></div>
    <div class="container" style="position: relative;">
      <span class="section-eyebrow">Hubungi Kami</span>
      <h1>Kontak &amp; Media Sosial</h1>
      <p>Sampaikan pertanyaan, saran, permohonan kemitraan, atau pemesanan jumlah besar langsung kepada tim kami.</p>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <div class="inquiry-box">
        <div class="inquiry-info">
          <span class="section-eyebrow">Kantor Pusat &amp; Layanan Pelanggan</span>
          <h2 class="section-title">{{ $siteSetting->site_tagline ?? 'PT Sebastian Citra Indonesia' }}</h2>
          <p style="color: var(--coffee-900); font-weight: 500;">
            Tim layanan pelanggan kami siap membantu Anda setiap hari pada jam operasional gerai dan kantor pusat.
          </p>

          <ul class="inquiry-benefits">
            <li>📍 Alamat: {{ $siteSetting->address ?? 'Jl. Semanan Raya No. 27, Kalideres, Jakarta Barat' }}</li>
            <li>
              📞 Telepon / WA:
              @if($siteSetting?->whatsapp_url)
                <a href="{{ $siteSetting->whatsapp_url }}" target="_blank" rel="noopener noreferrer" style="text-decoration: underline;">{{ $siteSetting->phone ?? '0813-1899-9227' }}</a>
              @else
                {{ $siteSetting->phone ?? '0813-1899-9227' }}
              @endif
            </li>
            <li>✉️ Email: {{ $siteSetting->email ?? 'karirrotio@gmail.com' }}</li>
            <li>🕒 Jam Layanan: {{ $siteSetting->operational_hours ?? '07.00 – 22.00 WIB' }}</li>
          </ul>

          <div style="margin-top: 1.5rem;">
            <strong style="display: block; margin-bottom: 0.4rem; color: var(--coffee-950);">Ikuti Media Sosial Resmi Kami:</strong>
            <div class="social-links-row">
              @if($siteSetting?->whatsapp_url)
                <a href="{{ $siteSetting->whatsapp_url }}" target="_blank" rel="noopener noreferrer" class="social-pill">WhatsApp</a>
              @endif
              @if($siteSetting?->instagram_url)
                <a href="{{ $siteSetting->instagram_url }}" target="_blank" rel="noopener noreferrer" class="social-pill">Instagram</a>
              @endif
              @if($siteSetting?->tiktok_url)
                <a href="{{ $siteSetting->tiktok_url }}" target="_blank" rel="noopener noreferrer" class="social-pill">TikTok</a>
              @endif
              @if($siteSetting?->facebook_url)
                <a href="{{ $siteSetting->facebook_url }}" target="_blank" rel="noopener noreferrer" class="social-pill">Facebook</a>
              @endif
              @if($siteSetting?->youtube_url)
                <a href="{{ $siteSetting->youtube_url }}" target="_blank" rel="noopener noreferrer" class="social-pill">YouTube</a>
              @endif
              @if($siteSetting?->website_url)
                <a href="{{ $siteSetting->website_url }}" target="_blank" rel="noopener noreferrer" class="social-pill">rotio.id</a>
              @endif
            </div>
          </div>
        </div>

        <form class="inquiry-form" method="POST" action="{{ route('contact.store') }}">
          @csrf
          @if(session('success'))
            <div class="alert alert-success" style="margin-bottom: 0;">{{ session('success') }}</div>
          @endif

          <div class="form-row">
            <label>
              <span>Nama Lengkap *</span>
              <input type="text" name="name" value="{{ old('name') }}" required placeholder="Nama Anda / Instansi" />
              @error('name')<small class="field-error">{{ $message }}</small>@enderror
            </label>
            <label>
              <span>Email *</span>
              <input type="email" name="email" value="{{ old('email') }}" required placeholder="nama@email.com" />
              @error('email')<small class="field-error">{{ $message }}</small>@enderror
            </label>
          </div>
          <div class="form-row">
            <label>
              <span>Nomor Telepon / WhatsApp</span>
              <input type="text" name="phone" value="{{ old('phone') }}" placeholder="0812-xxxx-xxxx" />
              @error('phone')<small class="field-error">{{ $message }}</small>@enderror
            </label>
            <label>
              <span>Subjek Pesan *</span>
              <input type="text" name="subject" value="{{ old('subject') }}" required placeholder="Contoh: Big Order / Kemitraan" />
              @error('subject')<small class="field-error">{{ $message }}</small>@enderror
            </label>
          </div>
          <label>
            <span>Pesan *</span>
            <textarea name="message" rows="5" required placeholder="Tuliskan pesan Anda secara lengkap (minimal 10 karakter)...">{{ old('message') }}</textarea>
            @error('message')<small class="field-error">{{ $message }}</small>@enderror
          </label>
          <button type="submit" class="btn btn-primary btn-lg btn-block">Kirim Pesan Sekarang</button>
        </form>
      </div>
    </div>
  </section>
@endsection
