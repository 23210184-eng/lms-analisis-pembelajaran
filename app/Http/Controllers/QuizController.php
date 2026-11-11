<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Services\LearningAnalysisService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class QuizController extends Controller
{
    public function index(Course $course): View
    {
        $this->authorize('view', $course);

        $quizzes = $course->quizzes()->latest()->get();

        return view('quizzes.index', compact('course', 'quizzes'));
    }

    public function create(Course $course): View
    {
        $this->authorize('manage', $course);

        return view('quizzes.create', compact('course'));
    }

    public function store(Request $request, Course $course): RedirectResponse
    {
        $this->authorize('manage', $course);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $course->quizzes()->create($validated);

        return redirect()
            ->route('courses.quizzes.index', $course)
            ->with('success', 'Kuis berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(Course $course, Quiz $quiz): View
    {
        abort_unless($quiz->course_id === $course->id, 404);
        $this->authorize('manage', $course);

        return view('quizzes.edit', compact('course', 'quiz'));
    }

    public function update(
        Request $request,
        Course $course,
        Quiz $quiz
    ): RedirectResponse {
        abort_unless($quiz->course_id === $course->id, 404);
        $this->authorize('manage', $course);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $quiz->update($validated);

        return redirect()
            ->route('courses.quizzes.index', $course)
            ->with('success', 'Kuis berhasil diperbarui.');
    }

    public function destroy(
        Course $course,
        Quiz $quiz
    ): RedirectResponse {
        abort_unless($quiz->course_id === $course->id, 404);
        $this->authorize('manage', $course);

        if ($quiz->attempts()->exists()) {
            return redirect()
                ->route('courses.quizzes.index', $course)
                ->with('error', 'Kuis tidak dapat dihapus karena sudah memiliki riwayat pengerjaan mahasiswa.');
        }

        $quiz->delete();

        return redirect()
            ->route('courses.quizzes.index', $course)
            ->with('success', 'Kuis berhasil dihapus.');
    }

    public function take(Quiz $quiz): View
    {
        $this->authorize('take', $quiz);

        $quiz->load([
            'questions.options',
            'questions.competency',
        ]);

        return view(
            'mahasiswa.quizzes.take',
            compact('quiz')
        );
    }

    public function submit(
        Request $request,
        Quiz $quiz
    ): RedirectResponse {
        $this->authorize('take', $quiz);

        $quiz->load([
            'questions.options',
        ]);

        if ($quiz->questions->isEmpty()) {
            return redirect()
                ->route('mahasiswa.quizzes.take', $quiz)
                ->with('error', 'Kuis ini belum memiliki soal sehingga belum dapat dikerjakan.');
        }

        if ($quiz->questions->contains(fn ($question) => $question->options->isEmpty())) {
            return redirect()
                ->route('mahasiswa.quizzes.take', $quiz)
                ->with('error', 'Kuis ini belum siap dikerjakan karena ada soal yang belum memiliki pilihan jawaban.');
        }

        $rules = [];
        $messages = [];

        foreach ($quiz->questions as $index => $question) {
            $field = 'question_'.$question->id;

            $rules[$field] = [
                'required',
                Rule::in($question->options->pluck('id')->all()),
            ];

            $messages[$field.'.required'] = 'Jawaban untuk soal nomor '.($index + 1).' wajib dipilih.';
            $messages[$field.'.in'] = 'Pilihan jawaban untuk soal nomor '.($index + 1).' tidak valid.';
        }

        $request->validate($rules, $messages);

        $attempt = DB::transaction(function () use ($quiz, $request) {
            $attempt = QuizAttempt::create([
                'quiz_id' => $quiz->id,
                'student_id' => Auth::id(),
            ]);

            $correctCount = 0;

            foreach ($quiz->questions as $question) {
                $selectedOptionId = $request->input(
                    'question_'.$question->id
                );

                $option = $question->options
                    ->firstWhere('id', $selectedOptionId);

                abort_if($option === null, 404);

                $isCorrect = $option->is_correct;

                $attempt->answers()->create([
                    'question_id' => $question->id,
                    'option_id' => $option->id,
                    'is_correct' => $isCorrect,
                ]);

                if ($isCorrect) {
                    $correctCount++;
                }
            }

            $totalQuestions = $quiz->questions->count();

            $score = $totalQuestions > 0
                ? round(($correctCount / $totalQuestions) * 100)
                : 0;

            $attempt->update([
                'score' => $score,
            ]);

            return $attempt;
        });

        return redirect()
            ->route('mahasiswa.quizzes.result', $attempt);
    }

    public function history(Request $request): View
    {
        $course = $request->filled('course') ? Course::findOrFail($request->integer('course')) : null;
        if ($course !== null) {
            $this->authorize('view', $course);
        }

        $attempts = QuizAttempt::where('student_id', Auth::id())
            ->when($course !== null, fn ($query) => $query->whereHas('quiz', fn ($quiz) => $quiz->where('course_id', $course->id)))
            ->with('quiz')
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $courses = Course::query()
            ->whereHas('enrollments', fn ($query) => $query->where('student_id', Auth::id()))
            ->orderBy('name')
            ->get();

        return view(
            'mahasiswa.quizzes.history',
            compact('attempts', 'course', 'courses')
        );
    }

    public function result(QuizAttempt $attempt, LearningAnalysisService $analysis): View
    {
        $this->authorize('view', $attempt);

        $attempt->load([
            'quiz',
            'answers.question.competency',
            'answers.question.options',
        ]);

        $totalQuestions = $attempt->answers->count();

        $correctCount = $attempt->answers
            ->where('is_correct', true)
            ->count();

        $wrongCount = $totalQuestions - $correctCount;
        $competencySummary = $analysis->attemptCompetencySummary($attempt);

        return view(
            'mahasiswa.quizzes.result',
            compact(
                'attempt',
                'totalQuestions',
                'correctCount',
                'wrongCount',
                'competencySummary'
            )
        );
    }
}
