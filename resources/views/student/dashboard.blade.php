@extends('layouts.app')

@section('title', 'Dashboard Siswa')

@section('content')
<section id="view-dashboard" class="card">
  <div style="display:flex; justify-content:space-between; align-items:center;">
      <div>
        <h1>Halo, <span>{{ Auth::user()->name }}</span> 👋</h1>
        <p class="muted">Silakan selesaikan ujian yang tersedia.</p>
      </div>
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn secondary">Keluar</button>
      </form>
  </div>

  @if(session('success'))
    <div class="alert success" style="background: rgba(16,185,129,0.2); color: #6ee7b7; padding:12px; border-radius:8px; margin-bottom:12px;">
        {{ session('success') }}
    </div>
  @endif

  @if(session('error'))
    <div class="alert danger" style="background: rgba(239,68,68,0.2); color: #fca5a5; padding:12px; border-radius:8px; margin-bottom:12px;">
        {{ session('error') }}
    </div>
  @endif

  <div class="dashboard-grid">
    @forelse($exams as $exam)
        @php
            $result = $exam->results->first(); // Since we eager loaded with user filter
        @endphp
        <div class="dash-card" style="border-color: {{ $result ? 'var(--ok)' : '' }}">
            <h2>{{ $exam->title }}</h2>
            <p>{{ $exam->description }}</p>
            <div style="margin-top:12px;">
                @if($result)
                    <div class="pill timer" style="background:rgba(16,185,129,0.2); color:var(--ok); display:inline-block;">
                        Selesai (Nilai: {{ $result->score }})
                    </div>
                @else
                    <a href="{{ route('student.exam.show', $exam->slug) }}" class="btn primary">Mulai Ujian</a>
                @endif
            </div>
        </div>
    @empty
        <div style="grid-column: 1 / -1; text-align:center; padding:40px; color:var(--muted);">
            Belum ada ujian yang tersedia.
        </div>
    @endforelse
  </div>
</section>
@endsection
