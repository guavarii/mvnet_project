@extends('layouts.app')

@section('title', 'Tambah Mapel')

@section('content')
<section class="card">
  <h1>Tambah Mata Pelajaran Baru</h1>
  
  <form action="{{ route('admin.exams.store') }}" method="POST" style="margin-top:20px;">
    @csrf

    @if ($errors->any())
        <div class="alert" style="margin-bottom:15px;">{{ $errors->first() }}</div>
    @endif

    <div style="margin-bottom:15px;">
        <label>Judul Mapel</label>
        <input type="text" name="title" required placeholder="Contoh: Bahasa Inggris" style="width:100%;">
    </div>

    <div style="margin-bottom:15px;">
        <label>Deskripsi Singkat</label>
        <input type="text" name="description" placeholder="Deskripsi ujian..." style="width:100%;">
    </div>

    <div class="row">
        <div>
            <label>Tipe Ujian</label>
            <select name="type" style="width:100%; padding:12px; border-radius:12px; background:#0b1222; color:var(--text); border:1px solid rgba(148,163,184,.25);">
                <option value="academic">Akademik (Benar/Salah)</option>
                <option value="likert">Kuesioner (Skala Sikap)</option>
            </select>
        </div>
        <div>
            <label>Durasi (Menit)</label>
            <input type="number" name="duration_minutes" value="60" min="1" required style="width:100%;">
        </div>
    </div>

    <div style="display:flex; gap:10px; margin-top:20px;">
        <a href="{{ route('admin.exams.index') }}" class="btn secondary">Batal</a>
        <button type="submit" class="btn primary">Simpan Mapel</button>
    </div>
  </form>
</section>
@endsection
