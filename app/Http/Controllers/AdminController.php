<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\Question;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function dashboard()
    {
        $students = User::where('role', 'student')
            ->with(['student_summary', 'exam_results.exam'])
            ->get();

        return view('admin.dashboard', compact('students'));
    }

    // ===========================
    // EXAM MANAGEMENT (Mapel)
    // ===========================
    public function indexExams()
    {
        $exams = Exam::withCount('questions')->get();
        return view('admin.exams.index', compact('exams'));
    }

    public function createExam()
    {
        return view('admin.exams.create');
    }

    public function storeExam(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'type' => 'required|in:academic,likert',
            'duration_minutes' => 'required|integer|min:1'
        ]);

        Exam::create([
            'title' => $request->title,
            'slug' => Str::slug($request->title) . '-' . Str::random(4),
            'description' => $request->description,
            'type' => $request->type,
            'duration_minutes' => $request->duration_minutes
        ]);

        return redirect()->route('admin.exams.index')->with('success', 'Mata Pelajaran berhasil ditambahkan');
    }

    public function destroyExam(Exam $exam)
    {
        $exam->delete();
        return redirect()->route('admin.exams.index')->with('success', 'Mata Pelajaran berhasil dihapus');
    }

    // ===========================
    // QUESTION MANAGEMENT
    // ===========================
    public function indexQuestions(Exam $exam)
    {
        $exam->load('questions');
        return view('admin.exams.questions', compact('exam'));
    }

    public function storeQuestion(Request $request, Exam $exam)
    {
        $request->validate([
            'question_text' => 'required',
            'options' => 'required|array|min:2',
            // correct_answer required only for academic
        ]);

        Question::create([
            'exam_id' => $exam->id,
            'question_text' => $request->question_text,
            'options' => $request->options,
            'correct_answer' => $request->correct_answer // Can be null for likert
        ]);

        return redirect()->route('admin.exams.questions', $exam->id)->with('success', 'Soal berhasil ditambahkan');
    }

    public function destroyQuestion(Question $question)
    {
        $examId = $question->exam_id;
        $question->delete();
        return redirect()->route('admin.exams.questions', $examId)->with('success', 'Soal berhasil dihapus');
    }
}
