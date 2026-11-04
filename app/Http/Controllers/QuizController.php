<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class QuizController extends Controller
{
    public function index(Course $course): View
    {
        /** @var User $user */
        $user = Auth::user();

        if ($user->role === 'dosen') {
            abort_unless($course->lecturer_id === $user->id, 403);
        } else {
            $enrolled = Enrollment::query()
                ->where('student_id', $user->id)
                ->where('course_id', $course->id)
                ->exists();

            abort_unless($enrolled, 403);
        }

        $quizzes = $course->quizzes()->latest()->get();

        return view('quizzes.index', compact('course', 'quizzes'));
    }

    public function create(Course $course): View
    {
        return view('quizzes.create', compact('course'));
    }

    public function store(Request $request, Course $course): RedirectResponse
    {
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

        return view('quizzes.edit', compact('course', 'quiz'));
    }

    public function update(
        Request $request,
        Course $course,
        Quiz $quiz
    ): RedirectResponse {
        abort_unless($quiz->course_id === $course->id, 404);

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
        $this->authorizeEnrollment($quiz);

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
        $this->authorizeEnrollment($quiz);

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
                Rule::exists('options', 'id')
                    ->where('question_id', $question->id),
            ];

            $messages[$field.'.required'] = 'Jawaban untuk soal nomor '.($index + 1).' wajib dipilih.';
            $messages[$field.'.exists'] = 'Pilihan jawaban untuk soal nomor '.($index + 1).' tidak valid.';
        }

        $request->validate($rules, $messages);

        $attempt = QuizAttempt::create([
            'quiz_id' => $quiz->id,
            'student_id' => Auth::id(),
        ]);

        $correctCount = 0;

        foreach ($quiz->questions as $question) {

            $selectedOptionId = $request->input(
                'question_'.$question->id
            );

            $option = $question->options()
                ->whereKey($selectedOptionId)
                ->firstOrFail();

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

        return redirect()
            ->route('mahasiswa.quizzes.result', $attempt);
    }

    public function history(): View
    {
        $attempts = QuizAttempt::where('student_id', Auth::id())
            ->with('quiz')
            ->latest()
            ->get();

        return view(
            'mahasiswa.quizzes.history',
            compact('attempts')
        );
    }

    public function result(QuizAttempt $attempt): View
    {
        abort_unless($attempt->student_id === Auth::id(), 403);

        $attempt->load([
            'quiz',
            'answers.question.competency',
            'answers.question.options',
            'answers.option',
        ]);

        $totalQuestions = $attempt->answers->count();

        $correctCount = $attempt->answers
            ->where('is_correct', true)
            ->count();

        $wrongCount = $totalQuestions - $correctCount;

        return view(
            'mahasiswa.quizzes.result',
            compact(
                'attempt',
                'totalQuestions',
                'correctCount',
                'wrongCount'
            )
        );
    }

    /**
     * Pastikan mahasiswa terdaftar pada mata kuliah kuis tersebut.
     */
    protected function authorizeEnrollment(Quiz $quiz): void
    {
        $enrolled = Enrollment::query()
            ->where('student_id', Auth::id())
            ->where('course_id', $quiz->course_id)
            ->exists();

        abort_unless($enrolled, 403);
    }
}
