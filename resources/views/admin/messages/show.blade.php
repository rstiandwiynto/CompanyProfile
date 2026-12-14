@extends('layouts.admin')

@section('title', 'Detail Pesan Pengunjung')
@section('page_title', 'Detail Pesan Pengunjung')

@section('topbar_actions')
  <a href="{{ route('admin.messages.index') }}" class="btn btn-outline">&larr; Kembali ke Kotak Masuk</a>
@endsection

@section('content')
  <div class="panel-card" style="max-width: 760px;">
    <div class="panel-header">
      <div>
        <h2>{{ $messageItem->subject }}</h2>
        <div class="form-hint">Diterima pada {{ $messageItem->created_at->format('d M Y, H:i') }} WIB</div>
      </div>
      <span class="status-pill {{ $messageItem->is_read ? 'status-read' : 'status-unread' }}">
        {{ $messageItem->is_read ? 'Sudah Dibaca' : 'Belum Dibaca' }}
      </span>
    </div>

    <div style="display: grid; gap: 0.4rem; background: var(--cream-50); border: 1px solid var(--border-warm); border-radius: 12px; padding: 1rem; margin-bottom: 1.25rem;">
      <div><strong>Nama:</strong> {{ $messageItem->name }}</div>
      <div><strong>Email:</strong> {{ $messageItem->email }}</div>
      <div><strong>Telepon / WA:</strong> {{ $messageItem->phone ?: '-' }}</div>
    </div>

    <div style="line-height: 1.7; white-space: pre-line; margin-bottom: 1.5rem;">{{ $messageItem->message }}</div>

    <div style="display: flex; gap: 0.75rem; flex-wrap: wrap;">
      <form method="POST" action="{{ route('admin.messages.toggle-read', $messageItem) }}">
        @csrf
        @method('PATCH')
        <button type="submit" class="btn btn-outline">
          {{ $messageItem->is_read ? 'Tandai Belum Dibaca' : 'Tandai Sudah Dibaca' }}
        </button>
      </form>

      <form method="POST" action="{{ route('admin.messages.destroy', $messageItem) }}" onsubmit="return confirm('Hapus pesan ini secara permanen?');">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger">Hapus Pesan</button>
      </form>
    </div>
  </div>
@endsection
