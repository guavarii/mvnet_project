@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<section id="view-dashboard" class="card">
  <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
    <h1>Dashboard Admin</h1>
    <div style="display:flex; gap:10px;">
        <a href="{{ route('admin.exams.index') }}" class="btn primary">Kelola Mapel & Soal</a>
        <a href="{{ route('admin.users.index') }}" class="btn secondary">Kelola User</a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn danger">Keluar</button>
        </form>
    </div>
  </div>

  <h2 style="margin-bottom:10px; font-size:1.2rem; color:var(--muted);">Hasil Nilai Siswa</h2>

  <div style="overflow-x:auto;">
    <table style="width:100%; border-collapse:collapse; color:var(--text);">
        <thead>
            <tr style="border-bottom:1px solid rgba(148,163,184,0.2); text-align:left;">
                <th style="padding:12px;">Nama Siswa</th>
                <th style="padding:12px;">Total Skor</th>
                <th style="padding:12px;">Detail Ulangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($students as $student)
            <tr style="border-bottom:1px solid rgba(148,163,184,0.1);">
                <td style="padding:12px;">
                    <div>{{ $student->name }}</div>
                    <div class="small">{{ $student->username }}</div>
                </td>
                <td style="padding:12px; font-weight:bold; color:var(--brand);">
                    {{ $student->student_summary->total_score ?? 0 }}
                </td>
                <td style="padding:12px;">
                    @foreach($student->exam_results as $result)
                        <div class="pill timer" style="display:inline-block; font-size:0.8rem; margin-bottom:4px;">
                            {{ $result->exam->title }}: {{ $result->score }}
                        </div>
                    @endforeach
                    @if($student->exam_results->isEmpty())
                        <span style="color:var(--muted)">Belum ada ujian</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="3" style="padding:20px; text-align:center; color:var(--muted);">Belum ada data siswa.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
  </div>
</section>
@endsection
