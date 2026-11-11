<?php

namespace Database\Seeders;

use App\Enums\UserRole;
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
        if (app()->isProduction()) {
            throw new \RuntimeException('DosenDemoSeeder hanya boleh dijalankan di environment non-production.');
        }

        $lecturer = User::updateOrCreate(
            ['email' => 'budi@lms.test'],
            [
                'name' => 'Dr. Budi Santoso, M.Kom',
                'password' => Hash::make('password'),
                'role' => UserRole::Dosen->value,
                'email_verified_at' => now(),
            ]
        );

        $studentDefinitions = [
            'andi@lms.test' => 'Andi Pratama',
            'bunga@lms.test' => 'Bunga Lestari',
            'citra@lms.test' => 'Citra Dewi',
            'dimas@lms.test' => 'Dimas Saputra',
            'eka@lms.test' => 'Eka Putri',
            'fajar@lms.test' => 'Fajar Nugroho',
            'gita@lms.test' => 'Gita Maharani',
            'hana@lms.test' => 'Hana Safitri',
        ];

        $students = collect($studentDefinitions)->map(fn (string $name, string $email) => User::updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => Hash::make('password'),
                'role' => UserRole::Mahasiswa->value,
                'email_verified_at' => now(),
            ]
        ))->keyBy('email');

        $courseDefinitions = [
            [
                'code' => 'DEMO101',
                'name' => 'Dasar Analitik Pembelajaran',
                'description' => 'Mata kuliah demo untuk memperlihatkan dashboard dosen dengan data yang bervariasi.',
                'competencies' => [
                    'Pemahaman Konsep' => 'Mampu menjelaskan konsep dasar analitik pembelajaran.',
                    'Penerapan Analisis' => 'Mampu menerapkan teknik analisis pada data pembelajaran.',
                    'Interpretasi Data' => 'Mampu menafsirkan hasil analisis menjadi keputusan pengajaran.',
                ],
                'quizzes' => [
                    'Kuis Diagnostik' => 'Mengukur pemahaman awal mahasiswa.',
                    'Kuis Penerapan' => 'Mengukur kemampuan menerapkan dan menafsirkan analisis.',
                ],
                'students' => [
                    'andi@lms.test',
                    'bunga@lms.test',
                    'citra@lms.test',
                    'dimas@lms.test',
                    'eka@lms.test',
                    'fajar@lms.test',
                ],
                'patterns' => [
                    'andi@lms.test' => [[1, 1, 1], [3, 3, 2]],
                    'bunga@lms.test' => [[2, 2, 2], [2, 3, 2]],
                    'citra@lms.test' => [[1, 1, 1], [0, 1, 0]],
                    'dimas@lms.test' => [[3, 3, 3], [3, 3, 1]],
                    'eka@lms.test' => [[2, 2, 1], [2, 2, 2]],
                ],
                'ungraded' => ['andi@lms.test', 'citra@lms.test'],
            ],
            [
                'code' => 'DEMO102',
                'name' => 'Visualisasi Data Pendidikan',
                'description' => 'Mata kuliah demo kedua untuk menguji perbandingan kelas dan rekomendasi belajar.',
                'competencies' => [
                    'Literasi Visual' => 'Mampu memilih bentuk visual yang sesuai untuk data pendidikan.',
                    'Desain Dashboard' => 'Mampu menyusun dashboard yang informatif dan mudah dibaca.',
                    'Narasi Data' => 'Mampu menyampaikan temuan data secara ringkas dan tepat.',
                ],
                'quizzes' => [
                    'Kuis Literasi Visual' => 'Mengukur pemahaman dasar visualisasi data.',
                    'Kuis Narasi Data' => 'Mengukur kemampuan menafsirkan dan menceritakan data.',
                ],
                'students' => [
                    'andi@lms.test',
                    'bunga@lms.test',
                    'eka@lms.test',
                    'gita@lms.test',
                    'hana@lms.test',
                ],
                'patterns' => [
                    'andi@lms.test' => [[3, 3, 3], [1, 2, 2]],
                    'bunga@lms.test' => [[2, 2, 3], [2, 2, 2]],
                    'eka@lms.test' => [[1, 2, 2], [2, 1, 2]],
                    'gita@lms.test' => [[2, 2, 2], [3, 2, 2]],
                ],
                'ungraded' => ['gita@lms.test'],
            ],
        ];

        foreach ($courseDefinitions as $courseIndex => $courseDefinition) {
            $course = Course::updateOrCreate(
                ['code' => $courseDefinition['code']],
                [
                    'lecturer_id' => $lecturer->id,
                    'name' => $courseDefinition['name'],
                    'description' => $courseDefinition['description'],
                ]
            );

            $competencies = [];

            foreach ($courseDefinition['competencies'] as $name => $description) {
                $competency = Competency::updateOrCreate(
                    [
                        'course_id' => $course->id,
                        'name' => $name,
                    ],
                    ['description' => $description]
                );

                $competencies[$name] = $competency;

                Material::updateOrCreate(
                    [
                        'competency_id' => $competency->id,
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
                        'competency_id' => $competency->id,
                        'title' => 'Latihan '.$name,
                    ],
                    [
                        'course_id' => $course->id,
                        'description' => 'Latihan terbimbing untuk kompetensi '.$name.'.',
                        'content' => 'Latihan demo untuk kompetensi '.$name.'.',
                    ]
                );
            }

            $quizzes = [];

            foreach ($courseDefinition['quizzes'] as $title => $description) {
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

            foreach ($courseDefinition['students'] as $email) {
                $student = $students[$email] ?? null;

                if ($student === null) {
                    continue;
                }

                Enrollment::firstOrCreate([
                    'student_id' => $student->id,
                    'course_id' => $course->id,
                ]);
            }

            $competencyNames = array_keys($competencies);

            foreach (array_values($courseDefinition['students']) as $studentIndex => $email) {
                $student = $students[$email] ?? null;
                $patterns = $courseDefinition['patterns'][$email] ?? null;

                if ($student === null || $patterns === null) {
                    continue;
                }

                foreach ($quizzes as $quizIndex => $quiz) {
                    $correctCounts = $patterns[$quizIndex] ?? [0, 0, 0];
                    $correctByCompetency = [];

                    foreach ($competencyNames as $index => $competencyName) {
                        $correctByCompetency[$competencies[$competencyName]->id] = $correctCounts[$index] ?? 0;
                    }

                    $this->createAttempt(
                        $quiz,
                        $student,
                        $correctByCompetency,
                        now()
                            ->subDays(28 - ($courseIndex * 5) - ($quizIndex * 7) - $studentIndex)
                            ->startOfDay()
                            ->addHours(9 + $studentIndex)
                    );
                }

                if (in_array($email, $courseDefinition['ungraded'], true)) {
                    $this->createAttempt(
                        $quizzes[1],
                        $student,
                        [],
                        now()->subDays(2)->startOfDay()->addHours(15),
                        false
                    );
                }
            }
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
        $existing = QuizAttempt::query()
            ->where('quiz_id', $quiz->id)
            ->where('student_id', $student->id)
            ->when(
                $graded,
                fn ($query) => $query->whereNotNull('score'),
                fn ($query) => $query->whereNull('score')
            )
            ->first();

        if ($existing !== null) {
            return $existing;
        }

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
