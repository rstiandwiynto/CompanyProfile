@extends('layouts.admin')

@section('title', 'Manajemen Pengguna')
@section('page_title', 'Manajemen Pengguna (Admin & Editor)')

@section('topbar_actions')
  <a href="{{ route('admin.users.create') }}" class="btn btn-primary">+ Tambah Pengguna</a>
@endsection

@section('content')
  <div class="panel-card">
    <div class="table-wrap">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Nama</th>
            <th>Email</th>
            <th>Hak Akses</th>
            <th>Dibuat</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($users as $userItem)
            <tr>
              <td><strong>{{ $userItem->name }}</strong></td>
              <td>{{ $userItem->email }}</td>
              <td>
                <span class="role-badge {{ $userItem->isEditor() ? 'editor' : '' }}">
                  {{ strtoupper($userItem->role) }}
                </span>
              </td>
              <td>{{ $userItem->created_at?->format('d/m/Y') }}</td>
              <td style="white-space: nowrap;">
                <a href="{{ route('admin.users.edit', $userItem) }}" class="btn btn-outline btn-sm">Edit</a>
                @if(!$userItem->is(auth()->user()))
                  <form method="POST" action="{{ route('admin.users.destroy', $userItem) }}" style="display: inline;" onsubmit="return confirm('Hapus pengguna ini?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                  </form>
                @endif
              </td>
            </tr>
          @empty
            <tr><td colspan="5">Belum ada pengguna.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="pagination-wrapper">
      {{ $users->links() }}
    </div>
  </div>
@endsection
