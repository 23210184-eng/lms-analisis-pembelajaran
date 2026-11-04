<?php

namespace Database\Seeders;

use App\Models\Enrollment;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use Illuminate\Database\Seeder;

class QuizAttemptSeeder extends Seeder
{
    /**
     * Seed quiz attempts and answers for each enrolled student.
     */
    public function run(): void
    {
        $enrollments = Enrollment::with(['course.quizzes.questions.options', 'student'])->get();

        foreach ($enrollments as $enrollment) {
            $quizzes = $enrollment->course->quizzes;

            foreach ($quizzes as $quiz) {
                if ($quiz->questions->isEmpty()) {
                    continue;
                }

                $attempts = mt_rand(1, 2);

                for ($i = 0; $i < $attempts; $i++) {
                    $this->createAttempt($quiz, $enrollment->student_id);
                }
            }
        }
    }

    /**
     * Create a single attempt with randomized (ability-based) answers.
     */
    protected function createAttempt(Quiz $quiz, int $studentId): void
    {
        $ability = mt_rand(35, 95) / 100;

        $attempt = QuizAttempt::create([
            'quiz_id' => $quiz->id,
            'student_id' => $studentId,
        ]);

        $correctCount = 0;
        $total = 0;

        foreach ($quiz->questions as $question) {
            $options = $question->options;

            if ($options->isEmpty()) {
                continue;
            }

            $correctOption = $options->firstWhere('is_correct', true);
            $wrongOptions = $options->where('is_correct', false)->values();

            $isCorrect = false;
            $selected = $correctOption;

            if ($correctOption && mt_rand(0, 100) / 100 <= $ability) {
                $isCorrect = true;
            } elseif ($wrongOptions->isNotEmpty()) {
                $selected = $wrongOptions->random();
            }

            if (! $selected) {
                continue;
            }

            $attempt->answers()->create([
                'question_id' => $question->id,
                'option_id' => $selected->id,
                'is_correct' => $isCorrect,
            ]);

            $total++;

            if ($isCorrect) {
                $correctCount++;
            }
        }

        $attempt->update([
            'score' => $total > 0 ? round(($correctCount / $total) * 100) : 0,
        ]);
    }
}
