<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\ExamResult;
use App\Models\Question;
use App\Models\StudentSummary;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        
        // Get all exams with results if any
        $exams = Exam::with(['results' => function($q) use ($user) {
            $q->where('user_id', $user->id);
        }])->get();

        return view('student.dashboard', compact('exams'));
    }

    public function showExam(Exam $exam)
    {
        // Check if already taken
        if ($exam->results()->where('user_id', Auth::id())->exists()) {
            return redirect()->route('student.dashboard')->with('error', 'Anda sudah mengerjakan ujian ini.');
        }

        $exam->load('questions');
        return view('student.exam_show', compact('exam'));
    }

    public function submitExam(Request $request, Exam $exam)
    {
        if ($exam->results()->where('user_id', Auth::id())->exists()) {
            return redirect()->route('student.dashboard');
        }

        $answers = $request->input('answers', []);
        $questions = $exam->questions;
        $totalQuestions = $questions->count();
        $details = [];
        $score = 0;
        $correctCount = 0;

        if ($exam->type === 'academic') {
            foreach ($questions as $q) {
                $selected = isset($answers[$q->id]) ? (int)$answers[$q->id] : null;
                $isCorrect = ($selected === $q->correct_answer);
                
                if ($isCorrect) {
                    $correctCount++;
                }
                $details[$q->id] = $selected;
            }
            $score = $totalQuestions > 0 ? round(($correctCount / $totalQuestions) * 100) : 0;
        } 
        elseif ($exam->type === 'likert') {
            foreach ($questions as $q) {
                $selected = isset($answers[$q->id]) ? (int)$answers[$q->id] : null;
                $details[$q->id] = $selected;
                if ($selected !== null) {
                    // 0=5pts, 4=1pt
                    $score += (5 - $selected);
                }
            }
            // For likert, correct_count isn't really relevant, but let's keep it 0 or count answered?
            $correctCount = count(array_filter($details, fn($v) => $v !== null));
        }

        // Save Result
        ExamResult::create([
            'user_id' => Auth::id(),
            'exam_id' => $exam->id,
            'answers' => $details,
            'score' => $score,
            'correct_count' => $correctCount,
            'total_questions' => $totalQuestions
        ]);

        // Update Summary
        $this->updateStudentSummary(Auth::id());

        return redirect()->route('student.dashboard')->with('success', $exam->title . ' berhasil dikumpulkan!');
    }

    private function updateStudentSummary($userId)
    {
        $total = ExamResult::where('user_id', $userId)->sum('score');
        StudentSummary::updateOrCreate(
            ['user_id' => $userId],
            ['total_score' => $total]
        );
    }
}
