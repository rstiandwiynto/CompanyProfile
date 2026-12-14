@extends('layouts.admin')

@section('title', 'Pengaturan Informasi Website')
@section('page_title', 'Pengaturan Informasi Website & Media Sosial')

@section('content')
  <div class="panel-card">
    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="admin-form">
      @csrf
      @method('PUT')

      <div class="form-grid-2">
        <div class="form-group">
          <label for="site_name">Nama Website / Brand *</label>
          <input id="site_name" type="text" name="site_name" value="{{ old('site_name', $setting->site_name) }}" required />
          @error('site_name')<small class="field-error">{{ $message }}</small>@enderror
        </div>

        <div class="form-group">
          <label for="site_tagline">Sub-nama / Badan Hukum</label>
          <input id="site_tagline" type="text" name="site_tagline" value="{{ old('site_tagline', $setting->site_tagline) }}" />
          @error('site_tagline')<small class="field-error">{{ $message }}</small>@enderror
        </div>
      </div>

      <div class="form-group">
        <label for="logo">Logo Website (JPG, PNG, WEBP • Maks 2 MB)</label>
        @if($setting->logo_url)
          <div style="margin-bottom: 0.45rem;">
            <img src="{{ $setting->logo_url }}" alt="Logo Website" style="width: 72px; height: 72px; object-fit: cover; border-radius: 50%; border: 2px solid var(--gold-500);" />
          </div>
        @endif
        <input id="logo" type="file" name="logo" accept="image/jpeg,image/png,image/webp" />
        @error('logo')<small class="field-error">{{ $message }}</small>@enderror
      </div>

      <div class="form-group">
        <label for="announcement_text">Teks Pengumuman Top Bar</label>
        <input id="announcement_text" type="text" name="announcement_text" value="{{ old('announcement_text', $setting->announcement_text) }}" />
        @error('announcement_text')<small class="field-error">{{ $message }}</small>@enderror
      </div>

      <div class="form-group">
        <label for="address">Alamat Perusahaan</label>
        <textarea id="address" name="address" rows="2">{{ old('address', $setting->address) }}</textarea>
        @error('address')<small class="field-error">{{ $message }}</small>@enderror
      </div>

      <div class="form-grid-2">
        <div class="form-group">
          <label for="email">Email Resmi</label>
          <input id="email" type="email" name="email" value="{{ old('email', $setting->email) }}" />
          @error('email')<small class="field-error">{{ $message }}</small>@enderror
        </div>

        <div class="form-group">
          <label for="phone">Nomor Telepon / WA</label>
          <input id="phone" type="text" name="phone" value="{{ old('phone', $setting->phone) }}" />
          @error('phone')<small class="field-error">{{ $message }}</small>@enderror
        </div>
      </div>

      <div class="form-group">
        <label for="whatsapp_url">URL WhatsApp Resmi</label>
        <input id="whatsapp_url" type="url" name="whatsapp_url" value="{{ old('whatsapp_url', $setting->whatsapp_url) }}" placeholder="https://api.whatsapp.com/send?phone=6281318999227" />
        @error('whatsapp_url')<small class="field-error">{{ $message }}</small>@enderror
      </div>

      <div class="form-grid-2">
        <div class="form-group">
          <label for="operational_hours">Jam Operasional</label>
          <input id="operational_hours" type="text" name="operational_hours" value="{{ old('operational_hours', $setting->operational_hours) }}" />
        </div>

        <div class="form-group">
          <label for="website_url">URL Website Resmi</label>
          <input id="website_url" type="url" name="website_url" value="{{ old('website_url', $setting->website_url) }}" placeholder="https://www.rotio.id" />
          @error('website_url')<small class="field-error">{{ $message }}</small>@enderror
        </div>
      </div>

      <div class="form-grid-2">
        <div class="form-group">
          <label for="instagram_url">URL Instagram</label>
          <input id="instagram_url" type="url" name="instagram_url" value="{{ old('instagram_url', $setting->instagram_url) }}" />
          @error('instagram_url')<small class="field-error">{{ $message }}</small>@enderror
        </div>

        <div class="form-group">
          <label for="tiktok_url">URL TikTok</label>
          <input id="tiktok_url" type="url" name="tiktok_url" value="{{ old('tiktok_url', $setting->tiktok_url) }}" />
          @error('tiktok_url')<small class="field-error">{{ $message }}</small>@enderror
        </div>
      </div>

      <div class="form-grid-2">
        <div class="form-group">
          <label for="facebook_url">URL Facebook</label>
          <input id="facebook_url" type="url" name="facebook_url" value="{{ old('facebook_url', $setting->facebook_url) }}" />
          @error('facebook_url')<small class="field-error">{{ $message }}</small>@enderror
        </div>

        <div class="form-group">
          <label for="youtube_url">URL YouTube</label>
          <input id="youtube_url" type="url" name="youtube_url" value="{{ old('youtube_url', $setting->youtube_url) }}" />
          @error('youtube_url')<small class="field-error">{{ $message }}</small>@enderror
        </div>
      </div>

      <div>
        <button type="submit" class="btn btn-primary">Simpan Pengaturan Website</button>
      </div>
    </form>
  </div>
@endsection
