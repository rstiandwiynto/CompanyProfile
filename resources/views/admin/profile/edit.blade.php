@extends('layouts.admin')

@section('title', 'Profil Perusahaan')
@section('page_title', 'Manajemen Profil Perusahaan')

@section('content')
  <div class="panel-card">
    <form method="POST" action="{{ route('admin.profile.update') }}" class="admin-form">
      @csrf
      @method('PUT')

      <div class="form-grid-2">
        <div class="form-group">
          <label for="company_name">Nama Perusahaan *</label>
          <input id="company_name" type="text" name="company_name" value="{{ old('company_name', $profile->company_name) }}" required />
          @error('company_name')<small class="field-error">{{ $message }}</small>@enderror
        </div>

        <div class="form-group">
          <label for="tagline">Tagline Perusahaan</label>
          <input id="tagline" type="text" name="tagline" value="{{ old('tagline', $profile->tagline) }}" />
          @error('tagline')<small class="field-error">{{ $message }}</small>@enderror
        </div>
      </div>

      <div class="form-grid-2">
        <div class="form-group">
          <label for="hero_title">Judul Hero Homepage</label>
          <input id="hero_title" type="text" name="hero_title" value="{{ old('hero_title', $profile->hero_title) }}" />
          @error('hero_title')<small class="field-error">{{ $message }}</small>@enderror
        </div>

        <div class="form-group">
          <label for="established_date">Tanggal Berdiri</label>
          <input id="established_date" type="text" name="established_date" value="{{ old('established_date', $profile->established_date) }}" />
          @error('established_date')<small class="field-error">{{ $message }}</small>@enderror
        </div>
      </div>

      <div class="form-group">
        <label for="hero_subtitle">Subjudul Hero Homepage</label>
        <textarea id="hero_subtitle" name="hero_subtitle" rows="2">{{ old('hero_subtitle', $profile->hero_subtitle) }}</textarea>
        @error('hero_subtitle')<small class="field-error">{{ $message }}</small>@enderror
      </div>

      <div class="form-grid-2">
        <div class="form-group">
          <label for="founder">Pendiri</label>
          <input id="founder" type="text" name="founder" value="{{ old('founder', $profile->founder) }}" />
        </div>
        <div class="form-group">
          <label for="outlets_count">Jumlah Gerai</label>
          <input id="outlets_count" type="text" name="outlets_count" value="{{ old('outlets_count', $profile->outlets_count) }}" />
        </div>
      </div>

      <div class="form-grid-2">
        <div class="form-group">
          <label for="cities_count">Jangkauan Kota</label>
          <input id="cities_count" type="text" name="cities_count" value="{{ old('cities_count', $profile->cities_count) }}" />
        </div>
        <div class="form-group">
          <label for="employees_count">Jumlah Karyawan</label>
          <input id="employees_count" type="text" name="employees_count" value="{{ old('employees_count', $profile->employees_count) }}" />
        </div>
      </div>

      <div class="form-group">
        <label for="purpose">Tujuan Perusahaan *</label>
        <textarea id="purpose" name="purpose" rows="3" required>{{ old('purpose', $profile->purpose) }}</textarea>
        @error('purpose')<small class="field-error">{{ $message }}</small>@enderror
      </div>

      <div class="form-group">
        <label for="vision">Visi Perusahaan *</label>
        <textarea id="vision" name="vision" rows="2" required>{{ old('vision', $profile->vision) }}</textarea>
        @error('vision')<small class="field-error">{{ $message }}</small>@enderror
      </div>

      <div class="form-group">
        <label for="mission">Misi Perusahaan (Pisahkan per baris) *</label>
        <textarea id="mission" name="mission" rows="5" required>{{ old('mission', $profile->mission) }}</textarea>
        <span class="form-hint">Setiap baris baru akan tampil sebagai poin misi di halaman Profil publik.</span>
        @error('mission')<small class="field-error">{{ $message }}</small>@enderror
      </div>

      <div class="form-group">
        <label for="history">Sejarah Singkat Perusahaan</label>
        <textarea id="history" name="history" rows="6">{{ old('history', $profile->history) }}</textarea>
        @error('history')<small class="field-error">{{ $message }}</small>@enderror
      </div>

      <div>
        <button type="submit" class="btn btn-primary">Simpan Perubahan Profil</button>
      </div>
    </form>
  </div>
@endsection
