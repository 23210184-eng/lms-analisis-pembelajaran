<?php

namespace Database\Seeders;

use App\Models\Competency;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Material;
use App\Models\Option;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DosenDemoSeeder extends Seeder
{
    /**
     * Isi data demo yang aman dijalankan berulang tanpa menghapus data lama.
     */
    public function run(): void
    {
        $lecturer = User::updateOrCreate(
            ['email' => 'budi@lms.test'],
            [
                'name' => 'Dr. Budi Santoso, M.Kom',
                'password' => Hash::make('password'),
                'role' => 'dosen',
                'email_verified_at' => now(),
            ]
        );

        $studentDefinitions = [
            ['name' => 'Andi Pratama', 'email' => 'andi@lms.test'],
            ['name' => 'Bunga Lestari', 'email' => 'bunga@lms.test'],
            ['name' => 'Citra Dewi', 'email' => 'citra@lms.test'],
            ['name' => 'Dimas Saputra', 'email' => 'dimas@lms.test'],
        ];

        $students = collect($studentDefinitions)->map(fn (array $student) => User::updateOrCreate(
            ['email' => $student['email']],
            [
                'name' => $student['name'],
                'password' => Hash::make('password'),
                'role' => 'mahasiswa',
                'email_verified_at' => now(),
            ]
        ))->keyBy('email');

        $course = Course::updateOrCreate(
            ['code' => 'DEMO101'],
            [
                'lecturer_id' => $lecturer->id,
                'name' => 'Dasar Analitik Pembelajaran',
                'description' => 'Mata kuliah demo untuk memperlihatkan dashboard dosen dengan data yang bervariasi.',
            ]
        );

        $competencyDefinitions = [
            'Pemahaman Konsep' => 'Mampu menjelaskan konsep dasar analitik pembelajaran.',
            'Penerapan Analisis' => 'Mampu menerapkan teknik analisis pada data pembelajaran.',
            'Interpretasi Data' => 'Mampu menafsirkan hasil analisis menjadi keputusan pengajaran.',
        ];

        $competencies = [];

        foreach ($competencyDefinitions as $name => $description) {
            $competencies[$name] = Competency::updateOrCreate(
                [
                    'course_id' => $course->id,
                    'name' => $name,
                ],
                ['description' => $description]
            );

            Material::updateOrCreate(
                [
                    'competency_id' => $competencies[$name]->id,
                    'title' => 'Materi '.$name,
                ],
                [
                    'course_id' => $course->id,
                    'description' => 'Ringkasan materi untuk kompetensi '.$name.'.',
                    'content' => 'Materi demo untuk kompetensi '.$name.'.',
                ]
            );

            Material::updateOrCreate(
                [
                    'competency_id' => $competencies[$name]->id,
                    'title' => 'Latihan '.$name,
                ],
                [
                    'course_id' => $course->id,
                    'description' => 'Latihan terbimbing untuk kompetensi '.$name.'.',
                    'content' => 'Latihan demo untuk kompetensi '.$name.'.',
                ]
            );
        }

        $quizDefinitions = [
            'Kuis Diagnostik' => 'Mengukur pemahaman awal mahasiswa.',
            'Kuis Penerapan' => 'Mengukur kemampuan menerapkan dan menafsirkan analisis.',
        ];

        $quizzes = [];

        foreach ($quizDefinitions as $title => $description) {
            $quiz = Quiz::updateOrCreate(
                [
                    'course_id' => $course->id,
                    'title' => $title,
                ],
                ['description' => $description]
            );

            $quizzes[] = $quiz;

            foreach ($competencies as $name => $competency) {
                for ($number = 1; $number <= 3; $number++) {
                    $question = Question::updateOrCreate(
                        [
                            'quiz_id' => $quiz->id,
                            'competency_id' => $competency->id,
                            'question' => 'Soal '.$number.' '.$title.' ('.$name.'): pilih jawaban yang paling tepat.',
                        ]
                    );

                    Option::updateOrCreate(
                        [
                            'question_id' => $question->id,
                            'option' => 'Jawaban benar untuk '.$name,
                        ],
                        ['is_correct' => true]
                    );

                    Option::updateOrCreate(
                        [
                            'question_id' => $question->id,
                            'option' => 'Jawaban kurang tepat untuk '.$name,
                        ],
                        ['is_correct' => false]
                    );
                }
            }
        }

        foreach ($students as $student) {
            Enrollment::firstOrCreate([
                'student_id' => $student->id,
                'course_id' => $course->id,
            ]);
        }

        $correctPatterns = [
            'andi@lms.test' => [[3, 3, 3], [3, 3, 2]],
            'bunga@lms.test' => [[2, 2, 2], [2, 3, 2]],
            'citra@lms.test' => [[1, 1, 1], [0, 1, 0]],
            'dimas@lms.test' => [[3, 3, 3], [3, 3, 1]],
        ];

        $competencyNames = array_keys($competencies);

        foreach ($students as $student) {
            $quizIds = collect($quizzes)->pluck('id');

            $alreadySeeded = QuizAttempt::query()
                ->where('student_id', $student->id)
                ->whereIn('quiz_id', $quizIds)
                ->exists();

            if ($alreadySeeded) {
                continue;
            }

            $patterns = $correctPatterns[$student->email] ?? [[2, 2, 2], [2, 2, 2]];

            foreach ($quizzes as $quizIndex => $quiz) {
                $correctCounts = $patterns[$quizIndex] ?? [2, 2, 2];
                $correctByCompetency = [];

                foreach ($competencyNames as $index => $competencyName) {
                    $correctByCompetency[$competencies[$competencyName]->id] = $correctCounts[$index] ?? 0;
                }

                $this->createAttempt(
                    $quiz,
                    $student,
                    $correctByCompetency,
                    now()->subDays(10 - ($quizIndex * 4))
                );
            }

            $this->createAttempt(
                $quizzes[1],
                $student,
                [],
                now()->subDay(),
                false
            );
        }
    }

    /**
     * Buat satu percobaan kuis beserta jawabannya.
     *
     * @param  array<int, int>  $correctByCompetency
     */
    protected function createAttempt(
        Quiz $quiz,
        User $student,
        array $correctByCompetency,
        CarbonInterface $createdAt,
        bool $graded = true
    ): QuizAttempt {
        $quiz->loadMissing(['questions.options', 'questions.competency']);

        $attempt = QuizAttempt::create([
            'quiz_id' => $quiz->id,
            'student_id' => $student->id,
            'score' => null,
        ]);

        $total = 0;
        $correct = 0;
        $counters = [];

        if ($graded) {
            foreach ($quiz->questions as $question) {
                $options = $question->options;

                if ($options->isEmpty()) {
                    continue;
                }

                $competencyId = $question->competency_id;
                $questionIndex = $counters[$competencyId] ?? 0;
                $counters[$competencyId] = $questionIndex + 1;

                $allowedCorrect = $correctByCompetency[$competencyId] ?? 0;
                $isCorrect = $questionIndex < $allowedCorrect;

                $selected = $isCorrect
                    ? $options->firstWhere('is_correct', true)
                    : $options->firstWhere('is_correct', false);

                $selected ??= $options->first();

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
                    $correct++;
                }
            }
        }

        $attempt->forceFill([
            'score' => $graded && $total > 0 ? (int) round(($correct / $total) * 100) : null,
            'created_at' => $createdAt,
            'updated_at' => $createdAt,
        ])->save();

        return $attempt;
    }
}
