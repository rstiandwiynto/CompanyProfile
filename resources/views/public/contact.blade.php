@extends('layouts.public')

@section('title', 'Kontak & Media Sosial — ' . ($siteSetting->site_name ?? "Roti'O"))

@section('content')
  <section class="page-hero">
    <div class="container">
      <span class="section-eyebrow eyebrow-gold">Hubungi Kami</span>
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

          <div class="contact-details-list">
            <div class="contact-detail-item">
              <span class="contact-detail-icon" aria-hidden="true">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
              </span>
              <div class="contact-detail-body">
                <span class="contact-detail-label">Alamat Kantor Pusat</span>
                <span class="contact-detail-value">{{ $siteSetting->address ?? 'Jl. Semanan Raya No. 27, Kalideres, Jakarta Barat' }}</span>
              </div>
            </div>

            <div class="contact-detail-item">
              <span class="contact-detail-icon" aria-hidden="true">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
              </span>
              <div class="contact-detail-body">
                <span class="contact-detail-label">Telepon / WhatsApp</span>
                @if($siteSetting?->whatsapp_url)
                  <a href="{{ $siteSetting->whatsapp_url }}" target="_blank" rel="noopener noreferrer" class="contact-detail-value">{{ $siteSetting->phone ?? '0813-1899-9227' }}</a>
                @else
                  <span class="contact-detail-value">{{ $siteSetting->phone ?? '0813-1899-9227' }}</span>
                @endif
              </div>
            </div>

            <div class="contact-detail-item">
              <span class="contact-detail-icon" aria-hidden="true">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
              </span>
              <div class="contact-detail-body">
                <span class="contact-detail-label">Email Resmi</span>
                <a href="mailto:{{ $siteSetting->email ?? 'karirrotio@gmail.com' }}" class="contact-detail-value">{{ $siteSetting->email ?? 'karirrotio@gmail.com' }}</a>
              </div>
            </div>

            <div class="contact-detail-item">
              <span class="contact-detail-icon" aria-hidden="true">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
              </span>
              <div class="contact-detail-body">
                <span class="contact-detail-label">Jam Layanan</span>
                <span class="contact-detail-value">{{ $siteSetting->operational_hours ?? '07.00 – 22.00 WIB' }}</span>
              </div>
            </div>
          </div>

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
              @if($siteSetting?->website_url)
                <a href="{{ $siteSetting->website_url }}" target="_blank" rel="noopener noreferrer" class="social-pill">rotio.id</a>
              @endif
            </div>
          </div>
        </div>

        <form class="inquiry-form contact-form-modern" method="POST" action="{{ route('contact.store') }}">
          @csrf
          <div class="form-card-header">
            <h3>Kirim Pesan Langsung</h3>
            <p>Isi formulir di bawah ini, tim kami akan segera merespons pesan Anda.</p>
          </div>

          @if(session('success'))
            <div class="alert alert-success" style="margin-bottom: 0;">{{ session('success') }}</div>
          @endif

          <div class="form-row">
            <label>
              <span>Nama Lengkap <em class="req-star">*</em></span>
              <input type="text" name="name" value="{{ old('name') }}" required placeholder="Nama Anda / Instansi" />
              @error('name')<small class="field-error">{{ $message }}</small>@enderror
            </label>
            <label>
              <span>Email <em class="req-star">*</em></span>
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
              <span>Subjek Pesan <em class="req-star">*</em></span>
              <input type="text" name="subject" value="{{ old('subject') }}" required placeholder="Contoh: Big Order / Kemitraan" />
              @error('subject')<small class="field-error">{{ $message }}</small>@enderror
            </label>
          </div>
          <label>
            <span>Pesan <em class="req-star">*</em></span>
            <textarea name="message" rows="5" required placeholder="Tuliskan pesan Anda secara lengkap (minimal 10 karakter)...">{{ old('message') }}</textarea>
            @error('message')<small class="field-error">{{ $message }}</small>@enderror
          </label>
          <button type="submit" class="btn btn-primary btn-lg btn-block submit-pill-btn">
            <span>Kirim Pesan Sekarang</span>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
          </button>
        </form>
      </div>
    </div>
  </section>
@endsection
