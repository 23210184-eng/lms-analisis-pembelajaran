<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOptionRequest;
use App\Http\Requests\UpdateOptionRequest;
use App\Models\Course;
use App\Models\Option;
use App\Models\Question;
use App\Models\Quiz;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class OptionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Course $course, Quiz $quiz, Question $question): View
    {
        $this->authorize('manage', $course);

        $options = $question->options()
            ->latest()
            ->get();

        return view('options.index', compact(
            'course',
            'quiz',
            'question',
            'options'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Course $course, Quiz $quiz, Question $question): View
    {
        $this->authorize('manage', $course);

        return view('options.create', compact(
            'course',
            'quiz',
            'question'
        ));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreOptionRequest $request, Course $course, Quiz $quiz, Question $question): RedirectResponse
    {
        $this->authorize('manage', $course);

        $validated = $request->validated();
        $validated['is_correct'] = $request->boolean('is_correct');

        $question->options()->create($validated);

        return redirect()
            ->route('courses.quizzes.questions.options.index', [
                'course' => $course->id,
                'quiz' => $quiz->id,
                'question' => $question->id,
            ])
            ->with('success', 'Pilihan jawaban berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Option $option): View
    {
        return view('options.show', compact('option'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Course $course, Quiz $quiz, Question $question, Option $option): View
    {
        abort_unless($option->question_id === $question->id, 404);
        $this->authorize('manage', $course);

        return view('options.edit', compact(
            'course',
            'quiz',
            'question',
            'option'
        ));
    }

    public function update(UpdateOptionRequest $request, Course $course, Quiz $quiz, Question $question, Option $option): RedirectResponse
    {
        abort_unless($option->question_id === $question->id, 404);
        $this->authorize('manage', $course);

        $validated = $request->validated();
        $validated['is_correct'] = $request->boolean('is_correct');

        $option->update($validated);

        return redirect()
            ->route('courses.quizzes.questions.options.index', [
                'course' => $course->id,
                'quiz' => $quiz->id,
                'question' => $question->id,
            ])
            ->with('success', 'Pilihan jawaban berhasil diperbarui.');
    }

    public function destroy(Course $course, Quiz $quiz, Question $question, Option $option): RedirectResponse
    {
        abort_unless($option->question_id === $question->id, 404);
        $this->authorize('manage', $course);

        if ($option->answers()->exists()) {
            return redirect()
                ->route('courses.quizzes.questions.options.index', [
                    'course' => $course->id,
                    'quiz' => $quiz->id,
                    'question' => $question->id,
                ])
                ->with('error', 'Pilihan jawaban tidak dapat dihapus karena sudah dipilih pada riwayat pengerjaan mahasiswa.');
        }

        if (Gate::denies('delete', $option)) {
            return redirect()
                ->route('courses.quizzes.questions.options.index', [
                    'course' => $course->id,
                    'quiz' => $quiz->id,
                    'question' => $question->id,
                ])
                ->with('error', 'Pilihan jawaban tidak dapat dihapus karena kuis sudah memiliki riwayat pengerjaan mahasiswa.');
        }

        $option->delete();

        return redirect()
            ->route('courses.quizzes.questions.options.index', [
                'course' => $course->id,
                'quiz' => $quiz->id,
                'question' => $question->id,
            ])
            ->with('success', 'Pilihan jawaban berhasil dihapus.');
    }
}
