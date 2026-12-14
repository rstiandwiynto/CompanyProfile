<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login Admin Panel — {{ $siteSetting->site_name ?? "Roti'O" }}</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,700;9..144,800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}" />
</head>
<body class="login-page">
  <div class="login-card">
    <div style="display: flex; align-items: center; gap: 0.85rem; margin-bottom: 1.5rem;">
      <div class="admin-brand-logo" style="width: 52px; height: 52px;">
        @if($siteSetting?->logo_url)
          <img src="{{ $siteSetting->logo_url }}" alt="Logo {{ $siteSetting->site_name }}" />
        @endif
      </div>
      <div>
        <strong style="font-family: var(--font-display); font-size: 1.5rem; color: var(--coffee-950); display: block; line-height: 1.1;">
          {{ $siteSetting->site_name ?? "Roti'O" }}
        </strong>
        <small style="color: var(--caramel-500); font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em;">
          Admin Panel Login
        </small>
      </div>
    </div>

    @if(session('status'))
      <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    @if($errors->any())
      <div class="alert alert-error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('login.attempt') }}" class="admin-form">
      @csrf
      <div class="form-group">
        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="admin@rotio.id" />
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <input id="password" type="password" name="password" required placeholder="Masukkan password" />
      </div>

      <label style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.86rem; font-weight: 600; color: var(--text-muted);">
        <input type="checkbox" name="remember" value="1" />
        <span>Ingat sesi login saya</span>
      </label>

      <button type="submit" class="btn btn-primary" style="width: 100%; padding: 0.85rem;">Masuk ke Dashboard</button>
    </form>

    <div style="margin-top: 1.5rem; padding-top: 1rem; border-top: 1px solid var(--border-warm); text-align: center; font-size: 0.85rem;">
      <a href="{{ route('home') }}" style="font-weight: 700; color: var(--coffee-900); text-decoration: none;">&larr; Kembali ke Website Utama</a>
    </div>
  </div>
</body>
</html>
