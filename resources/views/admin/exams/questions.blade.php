@extends('layouts.app')

@section('title', 'Kelola Soal')

@section('content')
<section class="card">
  <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
    <h1>Soal: {{ $exam->title }}</h1>
    <a href="{{ route('admin.exams.index') }}" class="btn secondary">Kembali</a>
  </div>

  <!-- Add Question Form -->
  <div style="background:#0f172a; padding:16px; border-radius:12px; margin-bottom:24px; border:1px solid rgba(148,163,184,.2);">
    <h3 style="margin-top:0;">Tambah Soal Baru</h3>
    <form action="{{ route('admin.questions.store', $exam->id) }}" method="POST">
        @csrf
        <div style="margin-bottom:12px;">
            <input type="text" name="question_text" required placeholder="Tulis pertanyaan..." style="width:100%;">
        </div>
        
        <div style="display:grid; grid-template-columns: 1fr 1fr; gap:10px; margin-bottom:12px;">
            <input type="text" name="options[]" required placeholder="Opsi A">
            <input type="text" name="options[]" required placeholder="Opsi B">
            <input type="text" name="options[]" required placeholder="Opsi C">
            <input type="text" name="options[]" required placeholder="Opsi D">
            @if($exam->type === 'likert')
            <input type="text" name="options[]" required placeholder="Opsi E (Opsional)">
            @endif
        </div>

        @if($exam->type === 'academic')
        <div style="margin-bottom:12px;">
            <select name="correct_answer" style="width:100%; padding:10px; border-radius:8px; background:#0b1222; color:var(--text); border:1px solid rgba(148,163,184,.25);">
                <option value="">Pilih Kunci Jawaban...</option>
                <option value="0">Opsi A</option>
                <option value="1">Opsi B</option>
                <option value="2">Opsi C</option>
                <option value="3">Opsi D</option>
            </select>
        </div>
        @endif

        <button type="submit" class="btn primary">Tambah Soal</button>
    </form>
  </div>

  <!-- List Questions -->
  <div style="display:grid; gap:16px;">
    @foreach($exam->questions as $index => $q)
    <div style="background:#0b1222; border:1px solid rgba(148,163,184,.15); border-radius:12px; padding:16px;">
        <div style="display:flex; justify-content:space-between;">
            <div style="font-weight:600; margin-bottom:8px;">{{ $index + 1 }}. {{ $q->question_text }}</div>
            <form action="{{ route('admin.questions.destroy', $q->id) }}" method="POST" onsubmit="return confirm('Hapus soal ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn danger" style="padding:4px 8px; font-size:0.8rem;">Hapus</button>
            </form>
        </div>
        <div style="margin-left:20px; font-size:0.9rem; color:var(--muted);">
            @foreach($q->options as $optIdx => $opt)
                <div style="{{ $optIdx === $q->correct_answer ? 'color:var(--brand); font-weight:bold;' : '' }}">
                    - {{ $opt }}
                </div>
            @endforeach
        </div>
    </div>
    @endforeach
  </div>
</section>
@endsection
