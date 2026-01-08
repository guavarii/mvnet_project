@extends('layouts.app')

@section('title', 'Masuk Ujian')

@section('content')
<section id="view-login" class="card">
  <h1>Masuk Ujian</h1>
  <p class="muted">Silakan login terlebih dahulu untuk memulai.</p>
  
  <form method="POST" action="{{ route('login') }}" class="login-grid">
    @csrf
    
    @if ($errors->any())
        <div class="alert">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="row">
      <div>
        <label>Nama Pengguna</label>
        <input name="username" type="text" placeholder="Contoh: siswa01" value="{{ old('username') }}" required autofocus />
      </div>
      <div>
        <label>Kata Sandi</label>
        <input name="password" type="password" placeholder="12345" required />
      </div>
    </div>
    
    <div class="row">
      <div>
        <label>Durasi Ujian (menit)</label>
        <input type="number" value="10" disabled title="Durasi ditentukan oleh sistem" />
      </div>
      <div>
        <label>&nbsp;</label>
        <button type="submit" class="btn primary" style="width:100%">Masuk</button>
      </div>
    </div>
    <div class="small">Gunakan kata sandi: <b>12345</b></div>
  </form>
</section>
@endsection
