<?php

namespace App\Policies;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;

class CoursePolicy
{
    public function view(User $user, Course $course): bool
    {
        if ($user->role === 'dosen') {
            return $course->lecturer_id === $user->id;
        }

        if ($user->role !== 'mahasiswa') {
            return false;
        }

        return Enrollment::query()
            ->where('student_id', $user->id)
            ->where('course_id', $course->id)
            ->exists();
    }

    public function manage(User $user, Course $course): bool
    {
        return $user->role === 'dosen' && $course->lecturer_id === $user->id;
    }

    public function viewStudents(User $user, Course $course): bool
    {
        return $this->manage($user, $course);
    }
}
