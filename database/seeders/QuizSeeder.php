<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Quiz;
use Illuminate\Database\Seeder;

class QuizSeeder extends Seeder
{
    /**
     * Seed quizzes, questions, and options for each course.
     */
    public function run(): void
    {
        $quizTitles = [
            'PW101' => ['Kuis HTML & CSS', 'Kuis JavaScript & PHP'],
            'BD201' => ['Kuis Perancangan Basis Data', 'Kuis SQL & Normalisasi'],
            'SD301' => ['Kuis Struktur Data Dasar', 'Kuis Algoritma'],
            'JK401' => ['Kuis Dasar Jaringan', 'Kuis Subnetting & Routing'],
        ];

        foreach ($quizTitles as $courseCode => $titles) {
            $course = Course::with('competencies')->where('code', $courseCode)->firstOrFail();

            foreach ($titles as $index => $title) {
                $quiz = Quiz::updateOrCreate(
                    [
                        'course_id' => $course->id,
                        'title' => $title,
                    ],
                    [
                        'description' => 'Kuis untuk mengukur penguasaan kompetensi '.$course->name.'.',
                    ]
                );

                $this->seedQuestions($quiz, $course, $index);
            }
        }
    }

    /**
     * Create questions and options for a quiz based on the course competencies.
     */
    protected function seedQuestions(Quiz $quiz, Course $course, int $offset): void
    {
        $competencies = $course->competencies->values();

        if ($competencies->isEmpty()) {
            return;
        }

        $number = 1;

        foreach ($competencies as $competency) {
            $questionsPerCompetency = 2;

            for ($i = 0; $i < $questionsPerCompetency; $i++) {
                $question = $quiz->questions()->updateOrCreate(
                    [
                        'competency_id' => $competency->id,
                        'question' => 'Soal '.$number.' ('.$competency->name.'): Manakah pilihan yang paling tepat?',
                    ]
                );

                $correctIndex = ($number + $offset) % 4;

                foreach (range(0, 3) as $optionIndex) {
                    $label = chr(65 + $optionIndex);

                    $question->options()->updateOrCreate(
                        [
                            'option' => 'Pilihan '.$label.' untuk '.$competency->name,
                        ],
                        [
                            'is_correct' => $optionIndex === $correctIndex,
                        ]
                    );
                }

                $number++;
            }
        }
    }
}
