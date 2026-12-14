@extends('layouts.admin')

@section('title', 'Pesan Pengunjung')
@section('page_title', 'Manajemen Pesan Pengunjung')

@section('content')
  <div class="panel-card">
    <div class="panel-header">
      <form method="GET" action="{{ route('admin.messages.index') }}" class="filter-bar">
        <select name="status">
          <option value="">Semua Pesan</option>
          <option value="unread" {{ $activeFilter === 'unread' ? 'selected' : '' }}>Belum Dibaca</option>
          <option value="read" {{ $activeFilter === 'read' ? 'selected' : '' }}>Sudah Dibaca</option>
        </select>
        <button type="submit" class="btn btn-dark btn-sm">Filter</button>
        @if($activeFilter !== '')
          <a href="{{ route('admin.messages.index') }}" class="btn btn-outline btn-sm">Reset</a>
        @endif
      </form>
    </div>

    <div class="table-wrap">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Pengirim</th>
            <th>Subjek</th>
            <th>Tanggal</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($messages as $msg)
            <tr>
              <td>
                <strong>{{ $msg->name }}</strong>
                <div class="form-hint">{{ $msg->email }} @if($msg->phone) • {{ $msg->phone }} @endif</div>
              </td>
              <td>{{ $msg->subject }}</td>
              <td>{{ $msg->created_at->format('d/m/Y H:i') }}</td>
              <td>
                <span class="status-pill {{ $msg->is_read ? 'status-read' : 'status-unread' }}">
                  {{ $msg->is_read ? 'Sudah Dibaca' : 'Belum Dibaca' }}
                </span>
              </td>
              <td style="white-space: nowrap;">
                <a href="{{ route('admin.messages.show', $msg) }}" class="btn btn-primary btn-sm">Baca</a>
                <form method="POST" action="{{ route('admin.messages.destroy', $msg) }}" style="display: inline;" onsubmit="return confirm('Hapus pesan ini?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="5">Belum ada pesan dari pengunjung.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="pagination-wrapper">
      {{ $messages->links() }}
    </div>
  </div>
@endsection
