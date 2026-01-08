@extends('layouts.app')

@section('title', 'Kelola Mata Pelajaran')

@section('content')
<section class="card">
  <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
    <h1>Daftar Mata Pelajaran</h1>
    <div style="display:flex; gap:10px;">
        <a href="{{ route('admin.dashboard') }}" class="btn secondary">Kembali</a>
        <a href="{{ route('admin.exams.create') }}" class="btn primary">+ Tambah Mapel</a>
    </div>
  </div>

  @if(session('success'))
    <div class="alert success" style="background: rgba(16,185,129,0.2); color: #6ee7b7; padding:12px; border-radius:8px; margin-bottom:12px;">
        {{ session('success') }}
    </div>
  @endif

  <div class="dashboard-grid">
    @foreach($exams as $exam)
    <div class="dash-card">
        <h2>{{ $exam->title }}</h2>
        <div style="margin-bottom:8px;">
            <span class="pill" style="font-size:0.75rem; background:#1f2937;">{{ $exam->type === 'academic' ? 'Akademik' : 'Kuesioner' }}</span>
            <span class="pill" style="font-size:0.75rem; background:#1f2937;">{{ $exam->questions_count }} Soal</span>
        </div>
        <p>{{ $exam->description }}</p>
        <div style="display:flex; gap:8px; margin-top:12px;">
            <a href="{{ route('admin.exams.questions', $exam->id) }}" class="btn primary" style="font-size:0.9rem;">Kelola Soal</a>
            <form action="{{ route('admin.exams.destroy', $exam->id) }}" method="POST" onsubmit="return confirm('Hapus mapel ini beserta semua soalnya?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn danger" style="font-size:0.9rem;">Hapus</button>
            </form>
        </div>
    </div>
    @endforeach
  </div>
</section>
@endsection
