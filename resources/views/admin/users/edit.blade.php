@extends('layouts.admin')

@section('title', 'Edit Pengguna')
@section('page_title', 'Edit Data Pengguna')

@section('topbar_actions')
  <a href="{{ route('admin.users.index') }}" class="btn btn-outline">&larr; Kembali</a>
@endsection

@section('content')
  <div class="panel-card" style="max-width: 680px;">
    <form method="POST" action="{{ route('admin.users.update', $userAccount) }}" class="admin-form">
      @csrf
      @method('PUT')

      <div class="form-group">
        <label for="name">Nama Lengkap *</label>
        <input id="name" type="text" name="name" value="{{ old('name', $userAccount->name) }}" required />
        @error('name')<small class="field-error">{{ $message }}</small>@enderror
      </div>

      <div class="form-grid-2">
        <div class="form-group">
          <label for="email">Email *</label>
          <input id="email" type="email" name="email" value="{{ old('email', $userAccount->email) }}" required />
          @error('email')<small class="field-error">{{ $message }}</small>@enderror
        </div>

        <div class="form-group">
          <label for="role">Hak Akses *</label>
          <select id="role" name="role" required>
            <option value="editor" {{ old('role', $userAccount->role) === 'editor' ? 'selected' : '' }}>Editor (Kelola Konten)</option>
            <option value="admin" {{ old('role', $userAccount->role) === 'admin' ? 'selected' : '' }}>Admin (Akses Penuh)</option>
          </select>
          @error('role')<small class="field-error">{{ $message }}</small>@enderror
        </div>
      </div>

      <div class="form-grid-2">
        <div class="form-group">
          <label for="password">Password Baru (Opsional)</label>
          <input id="password" type="password" name="password" placeholder="Kosongkan jika tidak diubah" />
          <span class="form-hint">Jika diisi: minimal 8 karakter, huruf kapital, angka, dan simbol.</span>
          @error('password')<small class="field-error">{{ $message }}</small>@enderror
        </div>

        <div class="form-group">
          <label for="password_confirmation">Konfirmasi Password Baru</label>
          <input id="password_confirmation" type="password" name="password_confirmation" />
        </div>
      </div>

      <div>
        <button type="submit" class="btn btn-primary">Perbarui Pengguna</button>
      </div>
    </form>
  </div>
@endsection
