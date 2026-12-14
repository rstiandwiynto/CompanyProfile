@extends('layouts.public')

@section('title', ($siteSetting->site_name ?? "Roti'O") . ' Indonesia — ' . ($sharedProfile->tagline ?? 'Harum Kopinya Menggoda, Hangatnya Selalu Dinanti'))

@push('styles')
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />
@endpush

@section('content')
  <!-- Hero Section -->
  <section class="hero" id="beranda">
    <div class="hero-bg-pattern" aria-hidden="true"></div>
    <div class="container hero-grid">
      <div class="hero-content">
        <div class="hero-pill">
          <span class="badge-gold">Sejak {{ $sharedProfile->established_date ?? '23 Mei 2012' }}</span>
          <span>{{ $sharedProfile->company_name ?? 'PT Sebastian Citra Indonesia' }}</span>
        </div>
        <h1>
          {{ $sharedProfile->hero_title ?? "Harum Kopinya Menggoda, Hangatnya Selalu Dinanti." }}
        </h1>
        <p class="hero-subtitle">
          {{ $sharedProfile->hero_subtitle ?? "Nikmati perpaduan sempurna crispy coffee crust beraroma kopi khas dengan kelembutan roti dan lelehan mentega gurih di dalamnya." }}
        </p>

        <div class="hero-cta-group">
          <a href="#menu" class="btn btn-primary btn-lg">
            <span>Jelajahi Menu Hangat</span>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
          </a>
          <a href="{{ route('profile') }}" class="btn btn-outline btn-lg">
            <span>Profil Perusahaan</span>
          </a>
        </div>

        <div class="hero-stats" aria-label="Pencapaian Roti'O Indonesia">
          <div class="stat-item">
            <strong>{{ $sharedProfile->outlets_count ?? '700+' }}</strong>
            <span>Gerai di Seluruh Indonesia</span>
          </div>
          <div class="stat-divider" aria-hidden="true"></div>
          <div class="stat-item">
            <strong>{{ $sharedProfile->cities_count ?? '110+' }}</strong>
            <span>Kota &amp; Titik Transit</span>
          </div>
          <div class="stat-divider" aria-hidden="true"></div>
          <div class="stat-item">
            <strong>{{ $sharedProfile->employees_count ?? '2.000+' }}</strong>
            <span>Karyawan Terlatih</span>
          </div>
        </div>
      </div>

      <!-- Hero Visual Showcase -->
      <div class="hero-visual">
        <div class="hero-card-stage">
          <div class="hero-bun-illustration" id="heroVisualBox">
            <div class="oven-badge">
              <span class="oven-temp">185°C</span>
              <span>Baru Keluar Oven</span>
            </div>

            <div class="bun-art-wrapper" aria-label="Ilustrasi Signature Coffee Bun Roti'O">
              <svg class="signature-bun-svg" viewBox="0 0 420 340" fill="none" xmlns="http://www.w3.org/2000/svg">
                <defs>
                  <radialGradient id="plateGlow" cx="50%" cy="55%" r="50%">
                    <stop offset="0%" stop-color="#FFB800" stop-opacity="0.35"/>
                    <stop offset="100%" stop-color="#FFB800" stop-opacity="0"/>
                  </radialGradient>
                  <linearGradient id="bunCrust" x1="210" y1="68" x2="210" y2="258" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#D78338"/>
                    <stop offset="45%" stop-color="#9E511E"/>
                    <stop offset="100%" stop-color="#5B2A10"/>
                  </linearGradient>
                  <linearGradient id="bunTopHighlight" x1="150" y1="78" x2="260" y2="170" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#F6B463" stop-opacity="0.85"/>
                    <stop offset="100%" stop-color="#B86224" stop-opacity="0"/>
                  </linearGradient>
                  <linearGradient id="plateGrad" x1="210" y1="215" x2="210" y2="295" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#FFFDF8"/>
                    <stop offset="100%" stop-color="#EDE0CE"/>
                  </linearGradient>
                </defs>

                <circle cx="210" cy="180" r="155" fill="url(#plateGlow)"/>
                <path class="steam steam-1" d="M155 68C145 50 165 38 154 20" stroke="#8C4A1F" stroke-width="3.5" stroke-linecap="round" opacity="0.45"/>
                <path class="steam steam-2" d="M210 56C200 36 222 24 210 6" stroke="#8C4A1F" stroke-width="4" stroke-linecap="round" opacity="0.55"/>
                <path class="steam steam-3" d="M265 68C255 50 275 38 264 20" stroke="#8C4A1F" stroke-width="3.5" stroke-linecap="round" opacity="0.45"/>

                <ellipse cx="210" cy="256" rx="162" ry="42" fill="#3A1F14" fill-opacity="0.14"/>
                <ellipse cx="210" cy="248" rx="156" ry="38" fill="url(#plateGrad)" stroke="#E3D2BA" stroke-width="2"/>
                <ellipse cx="210" cy="246" rx="122" ry="26" stroke="#F1E4D1" stroke-width="1.5"/>

                <ellipse cx="210" cy="244" rx="112" ry="22" fill="#2B140A" fill-opacity="0.28"/>
                <path d="M92 198C92 126 144 76 210 76C276 76 328 126 328 198C328 228 292 246 210 246C128 246 92 228 92 198Z" fill="url(#bunCrust)" stroke="#3A1F14" stroke-width="3"/>
                <path d="M116 172C120 120 162 86 210 86C258 86 298 118 302 168C272 152 240 164 210 156C180 148 145 154 116 172Z" fill="url(#bunTopHighlight)"/>
                <path d="M148 134C175 110 246 112 272 138" stroke="#F8C47E" stroke-width="3" stroke-linecap="round" opacity="0.65"/>
                <path d="M126 164C158 142 262 142 294 166" stroke="#4D220D" stroke-width="2.5" stroke-linecap="round" opacity="0.35"/>
              </svg>
            </div>

            <div class="sensory-callout callout-top">
              <span class="dot"></span>
              <div>
                <strong>Lapisan Krim Kopi Renyah</strong>
                <small>Aroma panggang khas yang ikonik</small>
              </div>
            </div>
            <div class="sensory-callout callout-bottom">
              <span class="dot"></span>
              <div>
                <strong>Inti Mentega Gurih</strong>
                <small>Lembut meleleh di setiap gigitan</small>
              </div>
            </div>
          </div>

          <div class="floating-signature-card">
            <div>
              <span class="tag-mini">Menu Ikonik #1</span>
              <strong>{{ $signatureMenu->name ?? "Roti'O Signature Coffee Bun" }}</strong>
              <span class="price-inline">Rp {{ number_format($signatureMenu->price ?? 14000, 0, ',', '.') }}</span>
            </div>
            <button type="button" class="btn btn-dark btn-sm" data-detail-id="{{ $signatureMenu ? 'menu-' . $signatureMenu->id : 'coffee-bun' }}">
              Detail Produk
            </button>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Sensory Marquee Strip -->
  <div class="sensory-marquee" aria-hidden="true">
    <div class="marquee-track">
      <span>★ SELALU DISAJIKAN HANGAT</span>
      <span>•</span>
      <span>AROMA KOPI AUTENTIK</span>
      <span>•</span>
      <span>MENTEGANYA GURIH MELELEH</span>
      <span>•</span>
      <span>{{ $sharedProfile->outlets_count ?? '700+' }} GERAI DI INDONESIA</span>
      <span>•</span>
      <span>STASIUN • BANDARA • MAL</span>
      <span>•</span>
      <span>HALAL CERTIFIED</span>
      <span>•</span>
      <span>SELALU DISAJIKAN HANGAT</span>
      <span>•</span>
      <span>AROMA KOPI AUTENTIK</span>
      <span>•</span>
      <span>MENTEGANYA GURIH MELELEH</span>
    </div>
  </div>

  <!-- Menu Explorer Section -->
  <section class="section menu-section" id="menu">
    <div class="container">
      <div class="section-header-row">
        <div>
          <span class="section-eyebrow">Sajian Hangat &amp; Segar</span>
          <h2 class="section-title">Menu Pilihan Roti'O Indonesia</h2>
          <p class="section-desc">Dari Coffee Bun legendaris hingga Pastry renyah dan Kopi'O Series yang pas menemani aktivitas Anda.</p>
        </div>

        <div class="menu-search-box">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
          <input type="search" id="menuSearchInput" placeholder="Cari Roti'O, Crombo'O, Latte..." aria-label="Cari menu Roti'O" />
        </div>
      </div>

      <div class="category-tabs" role="tablist" aria-label="Kategori Menu">
        <button type="button" class="tab-btn active" role="tab" aria-selected="true" data-category="all">Semua Menu</button>
        <button type="button" class="tab-btn" role="tab" aria-selected="false" data-category="signature">Signature Coffee Bun</button>
        <button type="button" class="tab-btn" role="tab" aria-selected="false" data-category="pastry">Pastry &amp; Croissant</button>
        <button type="button" class="tab-btn" role="tab" aria-selected="false" data-category="beverage">Kopi'O &amp; Minuman</button>
        <button type="button" class="tab-btn" role="tab" aria-selected="false" data-category="dessert">Ice Cream &amp; Dessert</button>
      </div>

      <div class="menu-grid" id="menuGrid"></div>

      <div class="empty-state" id="menuEmptyState" hidden>
        <p>Menu tidak ditemukan untuk pencarian tersebut. Coba kata kunci lain seperti <strong>Coffee Bun</strong> atau <strong>Croissant</strong>.</p>
        <button type="button" class="btn btn-outline btn-sm" id="resetMenuFilterBtn">Tampilkan Semua Menu</button>
      </div>
    </div>
  </section>

  <!-- Brand Identity & Profile Summary Section -->
  <section class="section identity-section" id="keunggulan">
    <div class="container">
      <div class="identity-grid">
        <div class="identity-visual-card">
          <div class="yellow-bag-showcase">
            <div class="bag-badge">Tas Kuning Ikonik Roti'O</div>
            <svg viewBox="0 0 320 320" fill="none" xmlns="http://www.w3.org/2000/svg" class="bag-svg" aria-label="Ilustrasi Identitas Kemasan Kuning Roti'O">
              <rect x="64" y="88" width="192" height="196" rx="18" fill="#FFB800" stroke="#3A1F14" stroke-width="4"/>
              <path d="M118 88C118 52 202 52 202 88" stroke="#3A1F14" stroke-width="7" stroke-linecap="round"/>
              <rect x="82" y="128" width="156" height="96" rx="14" fill="#FFFDF7" stroke="#3A1F14" stroke-width="3"/>
              <text x="160" y="176" text-anchor="middle" fill="#3A1F14" font-family="Fraunces, Georgia, serif" font-weight="800" font-size="36">Roti'O</text>
              <text x="160" y="202" text-anchor="middle" fill="#8C4A1F" font-family="Plus Jakarta Sans, sans-serif" font-weight="700" font-size="11" letter-spacing="2">FRESH FROM THE OVEN</text>
              <circle cx="96" cy="252" r="8" fill="#3A1F14" opacity="0.15"/>
              <circle cx="224" cy="252" r="8" fill="#3A1F14" opacity="0.15"/>
            </svg>
            <div class="bag-caption">
              <strong>Mudah Dikenali Dari Kejauhan</strong>
              <p>Perpaduan warna kuning hangat &amp; cokelat kopi menjadi ciri khas gerai serta kemasan kami di stasiun, bandara, hingga pusat perbelanjaan.</p>
            </div>
          </div>
        </div>

        <div class="identity-content">
          <span class="section-eyebrow">Tentang {{ $sharedProfile->company_name ?? 'PT Sebastian Citra Indonesia' }}</span>
          <h2 class="section-title">Dari Stasiun Kota Jakarta, Menghangatkan Penjuru Nusantara.</h2>
          <p class="identity-lead">
            {{ $sharedProfile->purpose ?? "Menghadirkan sajian roti kopi panggang hangat berkualitas tinggi yang halal dan ramah di kantong seluruh masyarakat Indonesia." }}
          </p>

          <div class="pillars-list">
            <article class="pillar-card">
              <div class="pillar-icon" aria-hidden="true">🎯</div>
              <div>
                <h3>Visi Perusahaan</h3>
                <p>{{ $sharedProfile->vision ?? 'Menghadirkan roti dengan cita rasa khas ke seluruh pelosok dunia dan berbagi kenangan manis di setiap gigitannya.' }}</p>
              </div>
            </article>
            <article class="pillar-card">
              <div class="pillar-icon" aria-hidden="true">🔥</div>
              <div>
                <h3>Selalu Disajikan Hangat</h3>
                <p>Setiap batch dipanggang langsung di gerai sepanjang hari sehingga kerenyahan crust kopi dan lelehan mentega selalu optimal.</p>
              </div>
            </article>
            <article class="pillar-card">
              <div class="pillar-icon" aria-hidden="true">☕</div>
              <div>
                <h3>Sensory Branding Aroma Kopi</h3>
                <p>Harum panggangan kopi autentik yang menguar dari gerai menjadi sapaan pertama bagi para komuter dan pelancong.</p>
              </div>
            </article>
          </div>

          <div style="margin-top: 1.5rem;">
            <a href="{{ route('profile') }}" class="btn btn-dark">Lihat Visi, Misi &amp; Sejarah Lengkap &rarr;</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Latest News Section -->
  <section class="section" id="berita">
    <div class="container">
      <div class="section-header-row">
        <div>
          <span class="section-eyebrow">Kabar Terbaru Perusahaan</span>
          <h2 class="section-title">Berita &amp; Artikel Roti'O</h2>
          <p class="section-desc">Ikuti peluncuran menu baru, ekspansi gerai, promo spesial, serta kegiatan sosial PT Sebastian Citra Indonesia.</p>
        </div>
        <a href="{{ route('news.index') }}" class="btn btn-outline">Semua Berita &rarr;</a>
      </div>

      @if($latestNews->isNotEmpty())
        <div class="news-grid">
          @foreach($latestNews as $article)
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
                <h3 class="news-title">
                  <a href="{{ route('news.show', $article->slug) }}">{{ $article->title }}</a>
                </h3>
                <p class="news-excerpt">{{ \Illuminate\Support\Str::limit($article->excerpt ?: strip_tags($article->content), 115) }}</p>
                <a href="{{ route('news.show', $article->slug) }}" class="news-read-more">Baca selengkapnya &rarr;</a>
              </div>
            </article>
          @endforeach
        </div>
      @else
        <div class="empty-state">
          <p>Belum ada berita yang dipublikasikan.</p>
        </div>
      @endif
    </div>
  </section>

  <!-- Featured Gallery Section -->
  <section class="section outlets-section" id="galeri">
    <div class="container">
      <div class="section-header-row">
        <div>
          <span class="section-eyebrow">Dokumentasi Produk &amp; Momen</span>
          <h2 class="section-title">Galeri Foto &amp; Video</h2>
          <p class="section-desc">Potret sajian hangat Roti'O dan video perjalanan anniversary bersama pelanggan di Indonesia.</p>
        </div>
        <a href="{{ route('gallery.index') }}" class="btn btn-dark">Buka Galeri Lengkap &rarr;</a>
      </div>

      @if($featuredGalleries->isNotEmpty())
        <div class="gallery-grid">
          @foreach($featuredGalleries as $item)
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
      @endif
    </div>
  </section>

  <!-- Widescreen Photo & Video Showcase Slider -->
  <section class="section showcase-section" id="sorotan">
    <div class="container">
      <div class="section-header-center">
        <span class="section-eyebrow">Galeri Layar Lebar</span>
        <h2 class="section-title">Sorotan Foto &amp; Video Roti'O</h2>
        <p class="section-desc">Nikmati tayangan visual produk unggulan dan video kampanye resmi PT Sebastian Citra Indonesia.</p>
      </div>

      @if($showcaseSlides->isNotEmpty())
        <div class="showcase-slider" id="showcaseSlider" aria-roledescription="carousel" aria-label="Slide Foto dan Video Roti'O">
          <div class="showcase-viewport">
            <div class="showcase-track" id="showcaseTrack">
              @foreach($showcaseSlides as $slide)
                <div class="showcase-slide" data-slide-index="{{ $loop->index }}">
                  <div class="showcase-media">
                    <span class="gallery-type-pill">{{ $slide->isVideo() ? 'Video' : 'Foto' }}</span>
                    @if($slide->isVideo())
                      <video controls muted playsinline preload="metadata" class="showcase-video">
                        <source src="{{ $slide->file_url }}" type="video/mp4" />
                        Browser Anda tidak mendukung pemutaran video.
                      </video>
                    @else
                      <img src="{{ $slide->file_url }}" alt="{{ $slide->title }}" loading="lazy" class="showcase-photo" />
                    @endif
                  </div>
                  <div class="showcase-caption">
                    <h3>{{ $slide->title }}</h3>
                    @if($slide->description)
                      <p>{{ $slide->description }}</p>
                    @endif
                  </div>
                </div>
              @endforeach
            </div>
          </div>

          <button type="button" class="showcase-nav-btn prev" id="showcasePrevBtn" aria-label="Slide sebelumnya">&lsaquo;</button>
          <button type="button" class="showcase-nav-btn next" id="showcaseNextBtn" aria-label="Slide berikutnya">&rsaquo;</button>

          <div class="showcase-dots" id="showcaseDots" role="tablist" aria-label="Pilih slide">
            @foreach($showcaseSlides as $slide)
              <button
                type="button"
                class="showcase-dot {{ $loop->first ? 'active' : '' }}"
                data-slide-to="{{ $loop->index }}"
                aria-label="Slide {{ $loop->iteration }}: {{ $slide->title }}"
              ></button>
            @endforeach
          </div>
        </div>
      @endif
    </div>
  </section>

  <!-- Store Locator Section -->
  <section class="section outlets-section" id="gerai">
    <div class="container">
      <div class="section-header-row">
        <div>
          <span class="section-eyebrow">Jaringan Gerai Nasional</span>
          <h2 class="section-title">Temukan Gerai Roti'O Terdekat</h2>
          <p class="section-desc">Hadir di titik mobilitas tinggi: Stasiun KRL &amp; Kereta Api, Bandara, Pusat Perbelanjaan, hingga Rumah Sakit.</p>
        </div>
        <div class="outlet-filters">
          <input type="search" id="outletSearchInput" placeholder="Cari kota, stasiun, mal..." aria-label="Cari gerai Roti'O" />
          <select id="outletTypeSelect" aria-label="Filter tipe lokasi gerai">
            <option value="all">Semua Tipe Lokasi</option>
            <option value="Stasiun">Stasiun &amp; KRL</option>
            <option value="Bandara">Bandara</option>
            <option value="Mal">Mal &amp; Pusat Kota</option>
            <option value="Rumah Sakit">Rumah Sakit</option>
          </select>
          <button type="button" class="btn btn-outline btn-sm" id="resetMapBtn">Reset Peta</button>
        </div>
      </div>

      <div class="outlet-map-frame">
        <div id="outletMap" class="outlet-map" aria-label="Peta sebaran gerai Roti'O di Indonesia"></div>
      </div>

      <div class="outlet-grid" id="outletGrid"></div>
    </div>
  </section>

  <!-- Contact / Big Order Inquiry Section -->
  <section class="section inquiry-section" id="pesan-acara">
    <div class="container">
      <div class="inquiry-box">
        <div class="inquiry-info">
          <span class="section-eyebrow">Hubungi Kami &amp; Pesanan Acara</span>
          <h2 class="section-title">Kirim Pesan, Pertanyaan Kemitraan, atau Pesanan Big Order</h2>
          <p>Terhubung langsung dengan tim {{ $sharedProfile->company_name ?? 'PT Sebastian Citra Indonesia' }} untuk pemesanan acara (mulai 30 box), kerja sama lokasi, maupun layanan pelanggan.</p>
          <ul class="inquiry-benefits">
            <li>✓ Dijamin hangat saat tiba di lokasi acara</li>
            <li>✓ Pilihan custom Coffee Bun, Pastry, dan Kopi'O Series</li>
            <li>✓ Dukungan pengiriman dari gerai terdekat di kota Anda</li>
          </ul>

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
          </div>
        </div>

        <form class="inquiry-form" method="POST" action="{{ route('contact.store') }}">
          @csrf
          @if(session('success'))
            <div class="alert alert-success" style="margin-bottom: 0;">{{ session('success') }}</div>
          @endif

          <div class="form-row">
            <label>
              <span>Nama Lengkap / Instansi</span>
              <input type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Rina / PT Maju Bersama" />
              @error('name')<small class="field-error">{{ $message }}</small>@enderror
            </label>
            <label>
              <span>Email</span>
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
              <span>Subjek Pesan</span>
              <input type="text" name="subject" value="{{ old('subject') }}" required placeholder="Pesanan Acara / Kemitraan / Masukan" />
              @error('subject')<small class="field-error">{{ $message }}</small>@enderror
            </label>
          </div>
          <label>
            <span>Pesan Lengkap</span>
            <textarea name="message" rows="3" required placeholder="Tuliskan detail kebutuhan atau pesan Anda (minimal 10 karakter)">{{ old('message') }}</textarea>
            @error('message')<small class="field-error">{{ $message }}</small>@enderror
          </label>
          <button type="submit" class="btn btn-primary btn-lg btn-block">Kirim Pesan ke Roti'O</button>
        </form>
      </div>
    </div>
  </section>
@endsection

@push('before_scripts')
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
  <script>
    window.ROTIO_MENU_ITEMS = @json($menuItems);
    window.ROTIO_LOGO_URL = @json($siteSetting?->logo_url ?? asset('assets/images/logo.png'));
  </script>
@endpush
