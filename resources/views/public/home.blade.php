@extends('layouts.public')

@section('title', ($siteSetting->site_name ?? "Roti'O") . ' Indonesia — ' . ($sharedProfile->tagline ?? 'Harum Kopinya Menggoda, Hangatnya Selalu Dinanti'))

@push('styles')
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />
@endpush

@section('content')
  <!-- Hero Section -->
  <section class="hero" id="beranda">
    <div class="container hero-grid">
      <div class="hero-content">
        <div class="hero-pill">
          <span>Sejak {{ $sharedProfile->established_date ?? '23 Mei 2012' }}</span>
          <span class="hero-pill-sep" aria-hidden="true">•</span>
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
            <span>Jelajahi Menu</span>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
          </a>
          <a href="{{ route('profile') }}" class="btn btn-outline btn-lg">
            <span>Profil Perusahaan</span>
          </a>
        </div>

        <div class="hero-stats" aria-label="Pencapaian Roti'O Indonesia">
          <div class="stat-item">
            <strong>{{ $sharedProfile->outlets_count ?? '700+' }}</strong>
            <span>Gerai di Indonesia</span>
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
        <div class="hero-product-frame" id="heroProductFrame">
          <div class="hero-product-stage cloud-sky-stage">
            <div class="cloud-layer cloud-back" aria-hidden="true">
              <span class="fluffy-cloud c1"></span>
              <span class="fluffy-cloud c2"></span>
            </div>

            <div class="cloud-sparkle s1" aria-hidden="true">✦</div>
            <div class="cloud-sparkle s2" aria-hidden="true">✦</div>

            <div class="cloud-bread-flyer">
              <img
                src="{{ $signatureMenu?->image_url ?? asset('assets/images/ROTIO ORIGINAL.png') }}"
                alt="{{ $signatureMenu->name ?? "Roti'O Signature Coffee Bun" }}"
                class="signature-bun-img"
              />
              <div class="bread-cloud-shadow" aria-hidden="true"></div>
            </div>

            <div class="cloud-layer cloud-front" aria-hidden="true">
              <span class="fluffy-cloud c3"></span>
              <span class="fluffy-cloud c4"></span>
            </div>
          </div>

          <div class="hero-product-footer">
            <div>
              <span class="tag-mini">Menu Ikonik Roti'O</span>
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
          <div class="brand-heritage-card">
            <div class="heritage-header">
              <img src="{{ $siteSetting?->logo_url ?? asset('assets/images/logo.png') }}" alt="Logo {{ $siteSetting->site_name ?? "Roti'O" }}" class="heritage-logo" />
              <div>
                <span class="heritage-eyebrow">Identitas Resmi</span>
                <strong>{{ $sharedProfile->company_name ?? 'PT Sebastian Citra Indonesia' }}</strong>
              </div>
            </div>

            <div class="heritage-divider"></div>

            <div class="heritage-facts">
              <div class="heritage-fact">
                <span class="fact-label">Berdiri Sejak</span>
                <strong>{{ $sharedProfile->established_date ?? '23 Mei 2012' }}</strong>
                <small>Gerai pertama di Stasiun Jakarta Kota</small>
              </div>
              <div class="heritage-fact">
                <span class="fact-label">Sertifikasi &amp; Mutu</span>
                <strong>Halal MUI &amp; BPOM RI</strong>
                <small>Bahan pilihan dipanggang segar di setiap gerai</small>
              </div>
              <div class="heritage-fact">
                <span class="fact-label">Jaringan Lokasi</span>
                <strong>Stasiun, Bandara, Mal &amp; Rumah Sakit</strong>
                <small>Menjangkau {{ $sharedProfile->cities_count ?? '110+' }} kota di Indonesia</small>
              </div>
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
              <div class="pillar-icon" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg>
              </div>
              <div>
                <h3>Visi Perusahaan</h3>
                <p>{{ $sharedProfile->vision ?? 'Menghadirkan roti dengan cita rasa khas ke seluruh pelosok dunia dan berbagi kenangan manis di setiap gigitannya.' }}</p>
              </div>
            </article>
            <article class="pillar-card">
              <div class="pillar-icon" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2c1.5 3.5 4 5.5 4 9a4 4 0 1 1-8 0c0-2 1-4 2-5.5C10.5 7 12 5 12 2Z"/><path d="M5 19h14"/></svg>
              </div>
              <div>
                <h3>Selalu Disajikan Hangat</h3>
                <p>Setiap batch dipanggang langsung di gerai sepanjang hari sehingga kerenyahan crust kopi dan lelehan mentega selalu optimal.</p>
              </div>
            </article>
            <article class="pillar-card">
              <div class="pillar-icon" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 8h1a4 4 0 1 1 0 8h-1"/><path d="M3 8h14v9a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4Z"/><line x1="6" x2="6" y1="2" y2="4"/><line x1="10" x2="10" y1="2" y2="4"/><line x1="14" x2="14" y1="2" y2="4"/></svg>
              </div>
              <div>
                <h3>Aroma Kopi Khas</h3>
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

  <!-- Widescreen Video Showcase Slider -->
  <section class="section showcase-section" id="sorotan">
    <div class="container">
      <div class="section-header-center">
        <span class="section-eyebrow">Galeri Video Layar Lebar</span>
        <h2 class="section-title">Sorotan Video Roti'O</h2>
        <p class="section-desc">Nikmati tayangan video promosi layar lebar seri produk dan momen hangat PT Sebastian Citra Indonesia.</p>
      </div>

      @if($showcaseSlides->isNotEmpty())
        <div class="showcase-slider" id="showcaseSlider" aria-roledescription="carousel" aria-label="Slide Video Roti'O">
          <div class="showcase-viewport">
            <div class="showcase-track" id="showcaseTrack">
              @foreach($showcaseSlides as $slide)
                <div class="showcase-slide" data-slide-index="{{ $loop->index }}">
                  <div class="showcase-media">
                    <span class="gallery-type-pill">Video</span>
                    <video
                      controls
                      muted
                      playsinline
                      {{ $loop->first ? 'autoplay' : '' }}
                      preload="{{ $loop->first ? 'auto' : 'metadata' }}"
                      class="showcase-video"
                    >
                      <source src="{{ $slide->file_url }}" type="video/mp4" />
                      Browser Anda tidak mendukung pemutaran video.
                    </video>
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
  <section class="section" id="gerai">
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
            <li>
              <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
              <span>Dijamin hangat saat tiba di lokasi acara</span>
            </li>
            <li>
              <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
              <span>Pilihan custom Coffee Bun, Pastry, dan Kopi'O Series</span>
            </li>
            <li>
              <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
              <span>Dukungan pengiriman dari gerai terdekat di kota Anda</span>
            </li>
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
