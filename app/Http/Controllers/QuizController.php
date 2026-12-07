<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\QuizAttempt;
use App\Models\Topic;
use App\Models\User;
use App\Services\SystemSettingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class QuizController extends Controller
{
    public function show(Topic $topic)
    {
        $this->ensureEnrolled($topic);

        $questions = $topic->questions()
            ->with('choices')
            ->get();

        abort_if(
            $questions->isEmpty(),
            404,
            'Topik ini belum memiliki kuis.'
        );

        $questions->each(
            fn ($question) => $question->setRelation(
                'choices',
                $question->choices->shuffle()->values()
            )
        );

        $lastAttempt = QuizAttempt::where('user_id', Auth::id())
            ->where('topic_id', $topic->id)
            ->orderByDesc('created_at')->orderByDesc('id')
            ->orderByDesc('id')
            ->first();

        return view('quiz.show', compact(
            'topic',
            'questions',
            'lastAttempt'
        ));
    }

    public function submit(Request $request, Topic $topic)
    {
        $this->ensureEnrolled($topic);

        $request->validate([
            'answers' => ['nullable', 'array'],
            'answers.*' => ['nullable', 'integer'],
        ]);

        $questions = $topic->questions()
            ->with('choices')
            ->get();

        abort_if($questions->isEmpty(), 404);

        $given = $request->input('answers', []);

        $attempt = DB::transaction(function () use (
            $questions,
            $given,
            $topic
        ) {
            $correct = 0;
            $rows = [];

            foreach ($questions as $question) {
                $selectedId = (int) ($given[$question->id] ?? 0);

                $choice = $question->choices->firstWhere(
                    'id',
                    $selectedId
                );

                $isCorrect = $choice
                    ? (bool) $choice->is_correct
                    : false;

                if ($isCorrect) {
                    $correct++;
                }

                $rows[] = [
                    'question_id' => $question->id,
                    'choice_id' => $choice?->id,
                    'is_correct' => $isCorrect,
                ];
            }

            $attempt = QuizAttempt::create([
                'user_id' => Auth::id(),
                'topic_id' => $topic->id,
                'score' => (int) round(
                    $correct / $questions->count() * 100
                ),
            ]);

            $attempt->answers()->createMany($rows);

            return $attempt;
        });

        ActivityLog::record('submit_quiz', [
            'course_id' => $topic->course_id,
            'topic_id' => $topic->id,
        ]);

        return redirect()->route('quiz.result', $attempt);
    }

    public function result(
        QuizAttempt $attempt,
        SystemSettingService $settings
    ) {
        abort_unless(
            $attempt->user_id === Auth::id(),
            403
        );

        $attempt->load(
            'topic.course',
            'answers.question.choices',
            'answers.choice'
        );

        $total = $attempt->answers->count();

        $correct = $attempt->answers
            ->where('is_correct', true)
            ->count();

        $weakThreshold = $settings->getInt('weak_threshold');
        $masteredThreshold = $settings->getInt('mastered_threshold');

        return view('quiz.result', compact(
            'attempt',
            'correct',
            'total',
            'weakThreshold',
            'masteredThreshold'
        ));
    }

    private function ensureEnrolled(Topic $topic): void
    {
        /** @var User|null $user */
        $user = Auth::user();

        abort_unless(
            $user !== null
            && $user->courses()
                ->where('courses.id', $topic->course_id)
                ->exists(),
            403
        );
    }
}
