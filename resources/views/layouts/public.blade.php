<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>@yield('title', ($siteSetting->site_name ?? "Roti'O") . ' Indonesia — Harumnya Menggoda, Hangatnya Selalu Dinanti')</title>
  <meta name="description" content="@yield('meta_description', ($siteSetting->site_name ?? "Roti'O") . ' (' . ($siteSetting->site_tagline ?? 'PT Sebastian Citra Indonesia') . ') — Coffee Bun hangat dengan aroma kopi khas dan mentega gurih, Pastry, serta Kopi\'O Series di seluruh Indonesia.')" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700;9..144,800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="{{ asset('assets/css/rotio.css') }}" />
  @stack('styles')
</head>
<body>
  <!-- Top Announcement Bar -->
  <div class="top-bar" role="region" aria-label="Informasi Perusahaan">
    <div class="container top-bar-inner">
      <p class="top-bar-text">
        <span class="pulse-dot" aria-hidden="true"></span>
        <span>{{ $siteSetting->announcement_text ?? 'Fresh From The Oven! Hadir hangat di seluruh Indonesia.' }}</span>
        <button type="button" class="promo-chip" data-copy-promo="HANGAT15" title="Klik untuk salin kode">HANGAT15</button>
      </p>
      <div class="top-bar-meta">
        <span>{{ $sharedProfile->outlets_count ?? '700+' }} Gerai di {{ $sharedProfile->cities_count ?? '110+' }} Kota</span>
        <span aria-hidden="true">•</span>
        <span>Halal Certified</span>
      </div>
    </div>
  </div>

  <!-- Sticky Navigation -->
  <header class="site-header" id="siteHeader">
    <div class="container header-inner">
      <a href="{{ route('home') }}" class="brand-logo" aria-label="Beranda {{ $siteSetting->site_name ?? "Roti'O" }}">
        <span class="logo-mark" aria-hidden="true">
          @if($siteSetting?->logo_url)
            <img src="{{ $siteSetting->logo_url }}" alt="Logo {{ $siteSetting->site_name }}" />
          @else
            <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
              <circle cx="24" cy="24" r="22" fill="#FFB800" stroke="#3A1F14" stroke-width="2.5"/>
              <ellipse cx="24" cy="26" rx="14" ry="11" fill="#8C4A1F" stroke="#3A1F14" stroke-width="2"/>
            </svg>
          @endif
        </span>
        <span class="logo-text">
          <strong>{{ $siteSetting->site_name ?? "Roti'O" }}</strong>
          <small>{{ $siteSetting->site_tagline ?? 'PT Sebastian Citra Indonesia' }}</small>
        </span>
      </a>

      <nav class="main-nav" aria-label="Navigasi Utama">
        <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
        <a href="{{ route('profile') }}" class="{{ request()->routeIs('profile') ? 'active' : '' }}">Profil</a>
        <a href="{{ route('news.index') }}" class="{{ request()->routeIs('news.*') ? 'active' : '' }}">Berita</a>
        <a href="{{ route('gallery.index') }}" class="{{ request()->routeIs('gallery.*') ? 'active' : '' }}">Galeri</a>
        <a href="{{ route('contact.index') }}" class="{{ request()->routeIs('contact.*') ? 'active' : '' }}">Kontak</a>
      </nav>

      <div class="header-actions">
        @auth
          <a href="{{ route('admin.dashboard') }}" class="btn btn-ghost btn-sm hide-mobile">Admin Panel</a>
        @else
          <a href="{{ route('login') }}" class="btn btn-ghost btn-sm hide-mobile">Masuk Admin</a>
        @endauth

        @if(request()->routeIs('home'))
          <button type="button" class="btn btn-primary btn-sm cart-trigger" id="openCartBtn" aria-label="Buka keranjang pesanan">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
            <span>Pesanan</span>
            <span class="cart-badge" id="cartCount">0</span>
          </button>
        @else
          <a href="{{ route('contact.index') }}" class="btn btn-primary btn-sm hide-mobile">Hubungi Kami</a>
        @endif

        <button type="button" class="mobile-menu-btn" id="mobileMenuBtn" aria-label="Buka menu navigasi" aria-expanded="false">
          <span></span><span></span><span></span>
        </button>
      </div>
    </div>

    <!-- Mobile Nav Drawer -->
    <div class="mobile-nav" id="mobileNav" hidden>
      <a href="{{ route('home') }}">Beranda</a>
      <a href="{{ route('profile') }}">Profil Perusahaan</a>
      <a href="{{ route('news.index') }}">Berita &amp; Artikel</a>
      <a href="{{ route('gallery.index') }}">Galeri Foto &amp; Video</a>
      <a href="{{ route('contact.index') }}">Kontak &amp; Media Sosial</a>
      @auth
        <a href="{{ route('admin.dashboard') }}">Dashboard Admin</a>
      @else
        <a href="{{ route('login') }}">Login Admin</a>
      @endauth
    </div>
  </header>

  <main>
    @yield('content')
  </main>

  <!-- Footer -->
  <footer class="site-footer">
    <div class="container footer-grid">
      <div class="footer-brand">
        <div class="brand-logo footer-logo">
          <span class="logo-text">
            <strong>{{ $siteSetting->site_name ?? "Roti'O" }}</strong>
            <small>{{ $siteSetting->site_tagline ?? 'PT Sebastian Citra Indonesia' }}</small>
          </span>
        </div>
        <p>Menghadirkan cita rasa roti kopi hangat, pastry renyah, dan minuman kopi pilihan di lebih dari {{ $sharedProfile->outlets_count ?? '700+' }} gerai di seluruh Indonesia sejak 2012.</p>
        <div class="trust-badges">
          <span>Halal MUI</span>
          <span>BPOM RI</span>
          <span>100% Fresh Baked</span>
        </div>
      </div>

      <div>
        <h4>Jelajahi</h4>
        <ul>
          <li><a href="{{ route('home') }}">Beranda</a></li>
          <li><a href="{{ route('profile') }}">Profil, Visi &amp; Misi</a></li>
          <li><a href="{{ route('news.index') }}">Berita &amp; Artikel</a></li>
          <li><a href="{{ route('gallery.index') }}">Galeri Foto &amp; Video</a></li>
          <li><a href="{{ route('contact.index') }}">Kontak Kami</a></li>
        </ul>
      </div>

      <div>
        <h4>Media Sosial</h4>
        <ul>
          @if($siteSetting?->instagram_url)
            <li><a href="{{ $siteSetting->instagram_url }}" target="_blank" rel="noopener noreferrer">Instagram</a></li>
          @endif
          @if($siteSetting?->tiktok_url)
            <li><a href="{{ $siteSetting->tiktok_url }}" target="_blank" rel="noopener noreferrer">TikTok</a></li>
          @endif
          @if($siteSetting?->facebook_url)
            <li><a href="{{ $siteSetting->facebook_url }}" target="_blank" rel="noopener noreferrer">Facebook</a></li>
          @endif
          @if($siteSetting?->youtube_url)
            <li><a href="{{ $siteSetting->youtube_url }}" target="_blank" rel="noopener noreferrer">YouTube</a></li>
          @endif
          @if($siteSetting?->website_url)
            <li><a href="{{ $siteSetting->website_url }}" target="_blank" rel="noopener noreferrer">Website Resmi</a></li>
          @endif
        </ul>
      </div>

      <div>
        <h4>Hubungi Kami</h4>
        <ul class="contact-list">
          <li><strong>Kantor Pusat:</strong> {{ $siteSetting->address ?? 'Jakarta Barat, Indonesia' }}</li>
          <li><strong>Email:</strong> {{ $siteSetting->email ?? 'karirrotio@gmail.com' }}</li>
          <li><strong>Telepon / WA:</strong> {{ $siteSetting->phone ?? '0813-1899-9227' }}</li>
          <li><strong>Jam Oven:</strong> {{ $siteSetting->operational_hours ?? '07.00 – 22.00 WIB' }}</li>
        </ul>
      </div>
    </div>

    <div class="container footer-bottom">
      <p>&copy; {{ date('Y') }} {{ $siteSetting->site_name ?? "Roti'O" }} Indonesia — {{ $siteSetting->site_tagline ?? 'PT Sebastian Citra Indonesia' }}. Seluruh hak cipta dilindungi.</p>
    </div>
  </footer>

  <!-- Product / Gallery Detail Modal -->
  <div class="modal-backdrop" id="productModal" aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
    <div class="modal-card">
      <button type="button" class="modal-close" id="closeModalBtn" aria-label="Tutup pratinjau">&times;</button>
      <div class="modal-body" id="modalBody"></div>
    </div>
  </div>

  <!-- Slide-Over Order Bag Drawer (Homepage) -->
  @if(request()->routeIs('home'))
  <aside class="cart-drawer-backdrop" id="cartBackdrop" aria-hidden="true">
    <div class="cart-drawer" role="dialog" aria-modal="true" aria-labelledby="cartTitle">
      <div class="cart-header">
        <div>
          <h3 id="cartTitle">Keranjang Pesanan</h3>
          <small>Simulasi pesan ambil di gerai atau antar cepat</small>
        </div>
        <button type="button" class="modal-close" id="closeCartBtn" aria-label="Tutup keranjang">&times;</button>
      </div>

      <div class="cart-outlet-selector">
        <label for="selectedOutletCart">Ambil di Gerai:</label>
        <select id="selectedOutletCart">
          <option value="Stasiun Gambir - Pintu Selatan">Stasiun Gambir - Pintu Selatan</option>
          <option value="Stasiun Pasar Senen">Stasiun Pasar Senen</option>
          <option value="Bandara Soekarno-Hatta Terminal 3">Bandara Soekarno-Hatta Terminal 3</option>
          <option value="Grand Indonesia Mall - LG">Grand Indonesia Mall - LG</option>
          <option value="Stasiun Bandung - Hall Utara">Stasiun Bandung - Hall Utara</option>
        </select>
      </div>

      <div class="cart-items" id="cartItemsList"></div>

      <div class="cart-promo-box">
        <input type="text" id="promoCodeInput" placeholder="Kode promo (coba: HANGAT15)" aria-label="Masukkan kode promo" />
        <button type="button" class="btn btn-dark btn-sm" id="applyPromoBtn">Pakai</button>
      </div>

      <div class="cart-summary">
        <div class="summary-row">
          <span>Subtotal</span>
          <span id="cartSubtotal">Rp 0</span>
        </div>
        <div class="summary-row discount-row" id="discountRow" hidden>
          <span>Diskon Promo (<span id="appliedPromoName"></span>)</span>
          <span id="cartDiscount">- Rp 0</span>
        </div>
        <div class="summary-row total-row">
          <strong>Total Pembayaran</strong>
          <strong id="cartTotal">Rp 0</strong>
        </div>
        <button type="button" class="btn btn-primary btn-lg btn-block" id="checkoutBtn">Konfirmasi Pesanan Hangat</button>
      </div>
    </div>
  </aside>
  @endif

  <!-- Back to Top -->
  <button type="button" class="back-to-top" id="backToTopBtn" aria-label="Kembali ke atas">&uarr;</button>

  <!-- Toast Notification -->
  <div class="toast" id="toast" role="status" aria-live="polite"></div>

  <script src="{{ asset('assets/js/rotio.js') }}"></script>
  @stack('scripts')
</body>
</html>
