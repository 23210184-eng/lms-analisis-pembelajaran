<?php

namespace App\Http\Middleware;

use App\Models\Course;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureCourseOwner
{
    /**
     * Pastikan dosen hanya mengakses mata kuliah miliknya sendiri.
     *
     * Route tanpa parameter "course" (index/create/store) dilewatkan begitu saja.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $course = $request->route('course');

        if ($course !== null) {
            if (! $course instanceof Course) {
                $course = Course::find($course);
            }

            if (! $course) {
                abort(404);
            }

            if ($course->lecturer_id !== $request->user()?->id) {
                abort(403);
            }
        }

        return $next($request);
    }
}
