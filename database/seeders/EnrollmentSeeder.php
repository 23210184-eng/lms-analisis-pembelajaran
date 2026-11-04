<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Database\Seeder;

class EnrollmentSeeder extends Seeder
{
    /**
     * Enroll demo students into courses.
     */
    public function run(): void
    {
        $enrollments = [
            'andi@lms.test' => ['PW101', 'BD201'],
            'bunga@lms.test' => ['PW101', 'SD301'],
            'citra@lms.test' => ['BD201', 'SD301'],
            'dimas@lms.test' => ['PW101', 'JK401'],
            'eka@lms.test' => ['SD301', 'JK401'],
        ];

        foreach ($enrollments as $email => $courseCodes) {
            $student = User::where('email', $email)->firstOrFail();

            foreach ($courseCodes as $code) {
                $course = Course::where('code', $code)->firstOrFail();

                Enrollment::firstOrCreate([
                    'student_id' => $student->id,
                    'course_id' => $course->id,
                ]);
            }
        }
    }
}
