<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>@yield('title', 'Admin Panel') — {{ $siteSetting->site_name ?? "Roti'O" }}</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}" />
</head>
<body>
  <div class="admin-shell" id="adminShell">
    <div class="admin-sidebar-backdrop" id="adminSidebarBackdrop" aria-hidden="true"></div>

    <aside class="admin-sidebar" id="adminSidebar" aria-label="Navigasi Sidebar Admin">
      <div class="admin-sidebar-head">
        <a href="{{ route('admin.dashboard') }}" class="admin-brand">
          <span class="admin-brand-logo">
            @if($siteSetting?->logo_url)
              <img src="{{ $siteSetting->logo_url }}" alt="Logo" />
            @endif
          </span>
          <div>
            <strong>{{ $siteSetting->site_name ?? "Roti'O" }}</strong>
            <small>CMS &amp; Admin Panel</small>
          </div>
        </a>

        <button type="button" class="admin-sidebar-close" id="adminSidebarClose" aria-label="Tutup menu navigasi">&times;</button>
      </div>

      <nav class="admin-nav" aria-label="Menu Admin">
        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
          <span>Dashboard</span>
        </a>

        <div class="admin-nav-section">Konten Website</div>
        <a href="{{ route('admin.news.index') }}" class="{{ request()->routeIs('admin.news.*') ? 'active' : '' }}">
          <span>Berita &amp; Artikel</span>
        </a>
        <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
          <span>Kategori Berita</span>
        </a>
        <a href="{{ route('admin.menus.index') }}" class="{{ request()->routeIs('admin.menus.*') ? 'active' : '' }}">
          <span>Menu &amp; Produk</span>
        </a>
        <a href="{{ route('admin.gallery.index') }}" class="{{ request()->routeIs('admin.gallery.*') ? 'active' : '' }}">
          <span>Galeri Foto &amp; Video</span>
        </a>

        @if(auth()->user()->isAdmin())
          <div class="admin-nav-section">Administrasi</div>
          <a href="{{ route('admin.profile.edit') }}" class="{{ request()->routeIs('admin.profile.*') ? 'active' : '' }}">
            <span>Profil Perusahaan</span>
          </a>
          <a href="{{ route('admin.messages.index') }}" class="{{ request()->routeIs('admin.messages.*') ? 'active' : '' }}">
            <span>Pesan Pengunjung</span>
          </a>
          <a href="{{ route('admin.settings.edit') }}" class="{{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
            <span>Pengaturan Website</span>
          </a>
          <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
            <span>Manajemen Pengguna</span>
          </a>
        @endif
      </nav>

      <div class="admin-sidebar-footer">
        <div class="admin-user-chip">
          <strong>{{ auth()->user()->name }}</strong>
          <span class="role-badge {{ auth()->user()->isEditor() ? 'editor' : '' }}" style="margin-top: 0.35rem;">
            {{ strtoupper(auth()->user()->role) }}
          </span>
        </div>

        <a href="{{ route('home') }}" class="btn btn-outline" style="color: var(--gold-400); border-color: rgba(255, 184, 0, 0.45);">
          Lihat Website Publik
        </a>

        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit" class="btn btn-primary" style="width: 100%;">Keluar (Logout)</button>
        </form>
      </div>
    </aside>

    <div class="admin-main">
      <header class="admin-topbar">
        <div class="admin-topbar-left">
          <button type="button" class="admin-menu-toggle" id="adminMenuToggle" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="adminSidebar">
            <span></span><span></span><span></span>
          </button>
          <h1>@yield('page_title', 'Dashboard')</h1>
        </div>
        <div class="admin-topbar-actions">
          @yield('topbar_actions')
        </div>
      </header>

      <div class="admin-content">
        @if(session('success'))
          <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
          <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        @if($errors->any())
          <div class="alert alert-error">
            <strong>Periksa kembali isian formulir:</strong>
            <ul style="margin: 0.4rem 0 0 1.2rem; padding: 0;">
              @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        @yield('content')
      </div>
    </div>
  </div>

  <script>
    (() => {
      const shell = document.getElementById('adminShell');
      const toggleBtn = document.getElementById('adminMenuToggle');
      const closeBtn = document.getElementById('adminSidebarClose');
      const backdrop = document.getElementById('adminSidebarBackdrop');
      const sidebar = document.getElementById('adminSidebar');
      if (!shell || !toggleBtn || !sidebar) return;

      function setOpen(isOpen) {
        shell.classList.toggle('sidebar-open', isOpen);
        toggleBtn.setAttribute('aria-expanded', String(isOpen));
        document.body.style.overflow = isOpen ? 'hidden' : '';
      }

      toggleBtn.addEventListener('click', () => {
        setOpen(!shell.classList.contains('sidebar-open'));
      });

      if (closeBtn) closeBtn.addEventListener('click', () => setOpen(false));
      if (backdrop) backdrop.addEventListener('click', () => setOpen(false));

      sidebar.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => setOpen(false));
      });

      document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && shell.classList.contains('sidebar-open')) {
          setOpen(false);
        }
      });

      window.addEventListener('resize', () => {
        if (window.innerWidth > 960 && shell.classList.contains('sidebar-open')) {
          setOpen(false);
        }
      });
    })();
  </script>
</body>
</html>
