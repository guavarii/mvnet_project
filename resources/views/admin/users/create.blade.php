@extends('layouts.app')

@section('title', 'Tambah User')

@section('content')
<section class="card">
  <h1>Tambah User Baru</h1>
  
  <form action="{{ route('admin.users.store') }}" method="POST" style="margin-top:20px;">
    @csrf

    @if ($errors->any())
        <div class="alert" style="margin-bottom:15px;">{{ $errors->first() }}</div>
    @endif

    <div style="margin-bottom:15px;">
        <label>Nama Lengkap</label>
        <input type="text" name="name" required placeholder="Contoh: Budi Santoso" style="width:100%;">
    </div>

    <div style="margin-bottom:15px;">
        <label>Username</label>
        <input type="text" name="username" required placeholder="Contoh: budi01" style="width:100%;">
    </div>

    <div style="margin-bottom:15px;">
        <label>Password</label>
        <input type="text" name="password" required placeholder="Minimal 5 karakter" style="width:100%;">
    </div>

    <div style="margin-bottom:15px;">
        <label>Role</label>
        <select name="role" style="width:100%; padding:12px; border-radius:12px; background:#0b1222; color:var(--text); border:1px solid rgba(148,163,184,.25);">
            <option value="student">Siswa</option>
            <option value="admin">Admin</option>
        </select>
    </div>

    <div style="display:flex; gap:10px; margin-top:20px;">
        <a href="{{ route('admin.users.index') }}" class="btn secondary">Batal</a>
        <button type="submit" class="btn primary">Simpan User</button>
    </div>
  </form>
</section>
@endsection
