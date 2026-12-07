<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Course;
use Illuminate\Support\Facades\Auth;

trait OwnsCourses
{
    /** Pastikan mata kuliah diampu oleh dosen yang sedang login. */
    protected function authorizeCourse(Course|int $course): Course
    {
        $id = $course instanceof Course ? $course->id : $course;

        return Course::where('id', $id)
            ->where('lecturer_id', Auth::id())
            ->firstOr(fn () => abort(403, 'Mata kuliah ini bukan milik kamu.'));
    }
}
