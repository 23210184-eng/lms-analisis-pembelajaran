<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Question;
use App\Models\Quiz;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class QuestionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Course $course, Quiz $quiz): View
    {
        $this->authorize('manage', $course);

        $questions = $quiz->questions()
            ->with('competency')
            ->latest()
            ->get();

        return view('questions.index', compact('course', 'quiz', 'questions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Course $course, Quiz $quiz): View
    {
        $this->authorize('manage', $course);

        $competencies = $course->competencies()->latest()->get();

        return view('questions.create', compact('course', 'quiz', 'competencies'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Course $course, Quiz $quiz): RedirectResponse
    {
        $this->authorize('manage', $course);

        $validated = $request->validate([
            'competency_id' => [
                'required',
                Rule::exists('competencies', 'id')->where('course_id', $course->id),
            ],
            'question' => 'required|string',
        ]);

        $quiz->questions()->create($validated);

        return redirect()
            ->route('courses.quizzes.questions.index', [
                'course' => $course->id,
                'quiz' => $quiz->id,
            ])
            ->with('success', 'Pertanyaan berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Course $course, Quiz $quiz, Question $question): View
    {
        $this->authorize('manage', $course);

        $competencies = $course->competencies()->latest()->get();

        return view('questions.edit', compact('course', 'quiz', 'question', 'competencies'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Course $course, Quiz $quiz, Question $question): RedirectResponse
    {
        $this->authorize('manage', $course);

        $validated = $request->validate([
            'competency_id' => [
                'required',
                Rule::exists('competencies', 'id')->where('course_id', $course->id),
            ],
            'question' => 'required|string',
        ]);

        $question->update($validated);

        return redirect()
            ->route('courses.quizzes.questions.index', [
                'course' => $course->id,
                'quiz' => $quiz->id,
            ])
            ->with('success', 'Pertanyaan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Course $course, Quiz $quiz, Question $question): RedirectResponse
    {
        $this->authorize('manage', $course);

        if ($question->answers()->exists()) {
            return redirect()
                ->route('courses.quizzes.questions.index', [
                    'course' => $course->id,
                    'quiz' => $quiz->id,
                ])
                ->with('error', 'Pertanyaan tidak dapat dihapus karena sudah memiliki riwayat jawaban mahasiswa.');
        }

        $question->delete();

        return redirect()
            ->route('courses.quizzes.questions.index', [
                'course' => $course->id,
                'quiz' => $quiz->id,
            ])
            ->with('success', 'Pertanyaan berhasil dihapus.');
    }
}
