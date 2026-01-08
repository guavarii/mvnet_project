@extends('layouts.app')

@section('title', $exam->title)

@section('content')
<form id="exam-form" method="POST" action="{{ route('student.exam.submit', $exam->slug) }}">
@csrf
<section id="view-exam" class="card">
  <div class="appbar">
    <div class="center" style="gap:8px">
      <div class="pill">👤 <span>{{ Auth::user()->name }}</span></div>
      <div class="pill">📄 Soal <span id="page-indicator">1/{{ $exam->questions->count() }}</span></div>
    </div>
    <div class="center">
        @if($exam->type === 'academic')
            <div id="timer" class="pill timer">⏳ <span id="clock">--:--</span></div>
        @endif
      <button type="button" onclick="confirmSubmit()" class="btn primary">Kumpulkan</button>
    </div>
  </div>

  <div id="question-container">
    @foreach($exam->questions as $index => $question)
    <div class="qcard {{ $index === 0 ? '' : 'hidden' }}" data-index="{{ $index }}">
      <div class="qhead">{{ $index + 1 }}. {{ $question->question_text }}</div>
      <div class="choices">
        @foreach($question->options as $optIndex => $optionText)
        <label class="choice">
          <input type="radio" name="answers[{{ $question->id }}]" value="{{ $optIndex }}">
          {{ $optionText }}
        </label>
        @endforeach
      </div>
    </div>
    @endforeach
  </div>

  <div class="nav">
    <button type="button" id="prev-btn" class="btn secondary" disabled>◀ Sebelumnya</button>
    <button type="button" id="next-btn" class="btn primary">Berikutnya ▶</button>
  </div>
</section>
</form>

@section('scripts')
<script>
    let currentIndex = 0;
    const totalQuestions = {{ $exam->questions->count() }};
    const durationMinutes = {{ $exam->duration_minutes }};
    const isAcademic = {{ $exam->type === 'academic' ? 'true' : 'false' }};
    
    let endTime = Date.now() + durationMinutes * 60 * 1000;

    const cards = document.querySelectorAll('.qcard');
    const prevBtn = document.getElementById('prev-btn');
    const nextBtn = document.getElementById('next-btn');
    const pageIndicator = document.getElementById('page-indicator');
    const clock = document.getElementById('clock');
    const timerPill = document.getElementById('timer');

    function updateNav() {
        cards.forEach((card, idx) => {
            if(idx === currentIndex) card.classList.remove('hidden');
            else card.classList.add('hidden');
        });
        
        prevBtn.disabled = currentIndex === 0;
        nextBtn.disabled = currentIndex === totalQuestions - 1;
        pageIndicator.textContent = `${currentIndex + 1}/${totalQuestions}`;
    }

    prevBtn.onclick = () => { if(currentIndex > 0) { currentIndex--; updateNav(); } };
    nextBtn.onclick = () => { if(currentIndex < totalQuestions - 1) { currentIndex++; updateNav(); } };

    if (isAcademic) {
        const timerInterval = setInterval(() => {
            const now = Date.now();
            const rem = Math.max(0, endTime - now);
            const m = Math.floor(rem / 60000);
            const s = Math.floor((rem % 60000) / 1000);
            clock.textContent = `${String(m).padStart(2,'0')}:${String(s).padStart(2,'0')}`;
            
            timerPill.classList.remove('warn', 'danger');
            if(rem <= 30000) timerPill.classList.add('warn');
            if(rem <= 10000) timerPill.classList.add('danger');

            if(rem <= 0) { clearInterval(timerInterval); document.getElementById('exam-form').submit(); }
        }, 1000);
    }

    function confirmSubmit() {
        if(confirm('Yakin ingin mengumpulkan jawaban?')) {
            document.getElementById('exam-form').submit();
        }
    }
</script>
@endsection
@endsection
