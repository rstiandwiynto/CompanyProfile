@extends('layouts.admin')

@section('title', 'Tambah Pengguna')
@section('page_title', 'Tambah Pengguna Baru')

@section('topbar_actions')
  <a href="{{ route('admin.users.index') }}" class="btn btn-outline">&larr; Kembali</a>
@endsection

@section('content')
  <div class="panel-card" style="max-width: 680px;">
    <form method="POST" action="{{ route('admin.users.store') }}" class="admin-form">
      @csrf
      <div class="form-group">
        <label for="name">Nama Lengkap *</label>
        <input id="name" type="text" name="name" value="{{ old('name') }}" required />
        @error('name')<small class="field-error">{{ $message }}</small>@enderror
      </div>

      <div class="form-grid-2">
        <div class="form-group">
          <label for="email">Email *</label>
          <input id="email" type="email" name="email" value="{{ old('email') }}" required />
          @error('email')<small class="field-error">{{ $message }}</small>@enderror
        </div>

        <div class="form-group">
          <label for="role">Hak Akses *</label>
          <select id="role" name="role" required>
            <option value="editor" {{ old('role', 'editor') === 'editor' ? 'selected' : '' }}>Editor (Kelola Konten)</option>
            <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin (Akses Penuh)</option>
          </select>
          @error('role')<small class="field-error">{{ $message }}</small>@enderror
        </div>
      </div>

      <div class="form-grid-2">
        <div class="form-group">
          <label for="password">Password *</label>
          <input id="password" type="password" name="password" required />
          <span class="form-hint">Minimal 8 karakter, wajib mengandung huruf kapital, angka, dan simbol.</span>
          @error('password')<small class="field-error">{{ $message }}</small>@enderror
        </div>

        <div class="form-group">
          <label for="password_confirmation">Konfirmasi Password *</label>
          <input id="password_confirmation" type="password" name="password_confirmation" required />
        </div>
      </div>

      <div>
        <button type="submit" class="btn btn-primary">Simpan Pengguna</button>
      </div>
    </form>
  </div>
@endsection
