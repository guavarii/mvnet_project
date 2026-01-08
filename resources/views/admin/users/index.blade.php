@extends('layouts.app')

@section('title', 'Kelola User')

@section('content')
<section class="card">
  <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
    <h1>Daftar Pengguna</h1>
    <div style="display:flex; gap:10px;">
        <a href="{{ route('admin.dashboard') }}" class="btn secondary">Kembali</a>
        <a href="{{ route('admin.users.create') }}" class="btn primary">+ Tambah User</a>
    </div>
  </div>

  @if(session('success'))
    <div class="alert success" style="background: rgba(16,185,129,0.2); color: #6ee7b7; padding:12px; border-radius:8px; margin-bottom:12px;">
        {{ session('success') }}
    </div>
  @endif

  <div style="overflow-x:auto;">
    <table style="width:100%; border-collapse:collapse; color:var(--text);">
        <thead>
            <tr style="border-bottom:1px solid rgba(148,163,184,0.2); text-align:left;">
                <th style="padding:12px;">Nama</th>
                <th style="padding:12px;">Username</th>
                <th style="padding:12px;">Role</th>
                <th style="padding:12px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr style="border-bottom:1px solid rgba(148,163,184,0.1);">
                <td style="padding:12px;">{{ $user->name }}</td>
                <td style="padding:12px;">{{ $user->username }}</td>
                <td style="padding:12px;">
                    <span class="pill" style="font-size:0.75rem; background:{{ $user->role === 'admin' ? '#7c3aed' : '#1f2937' }}">
                        {{ ucfirst($user->role) }}
                    </span>
                </td>
                <td style="padding:12px;">
                    @if($user->id !== auth()->id())
                    <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Hapus user ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn danger" style="padding:6px 12px; font-size:0.8rem;">Hapus</button>
                    </form>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
  </div>
</section>
@endsection
