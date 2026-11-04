<?php

namespace App\Policies;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Quiz;
use App\Models\User;

class QuizPolicy
{
    public function take(User $user, Quiz $quiz): bool
    {
        if ($user->role !== 'mahasiswa') {
            return false;
        }

        return Enrollment::query()
            ->where('student_id', $user->id)
            ->where('course_id', $quiz->course_id)
            ->exists();
    }

    public function manage(User $user, Quiz $quiz): bool
    {
        if ($user->role !== 'dosen') {
            return false;
        }

        return Course::query()
            ->whereKey($quiz->course_id)
            ->where('lecturer_id', $user->id)
            ->exists();
    }
}
