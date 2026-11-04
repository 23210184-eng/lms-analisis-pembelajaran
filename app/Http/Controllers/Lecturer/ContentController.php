<?php

namespace App\Http\Controllers\Lecturer;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Material;
use App\Models\Quiz;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ContentController extends Controller
{
    private const PER_PAGE = 15;

    public function index(Request $request): View
    {
        $courses = Course::query()
            ->where('lecturer_id', Auth::id())
            ->orderBy('name')
            ->get();

        $selectedCourse = null;

        if ($request->filled('course')) {
            $selectedCourse = $courses->firstWhere('id', $request->integer('course'));

            abort_if($selectedCourse === null, 404);
        }

        $tab = $request->query('tab', 'materi');

        if (! in_array($tab, ['materi', 'kuis'], true)) {
            $tab = 'materi';
        }

        $search = trim((string) $request->query('q', ''));
        $visibleCourses = $selectedCourse !== null
            ? collect([$selectedCourse])
            : $courses;

        $courseIds = $visibleCourses->pluck('id');

        $materials = null;
        $quizzes = null;

        if ($tab === 'materi') {
            $materials = Material::query()
                ->with([
                    'course:id,name,code',
                    'competency:id,name',
                ])
                ->whereIn('course_id', $courseIds)
                ->when($search !== '', fn ($query) => $query->where('title', 'like', '%'.$search.'%'))
                ->orderByDesc('created_at')
                ->orderByDesc('id')
                ->paginate(self::PER_PAGE)
                ->withQueryString();
        } else {
            $quizzes = Quiz::query()
                ->with('course:id,name,code')
                ->withCount(['questions', 'attempts'])
                ->withAvg(
                    ['attempts as average_score' => fn ($query) => $query->whereNotNull('score')],
                    'score'
                )
                ->whereIn('course_id', $courseIds)
                ->when($search !== '', fn ($query) => $query->where('title', 'like', '%'.$search.'%'))
                ->orderByDesc('created_at')
                ->orderByDesc('id')
                ->paginate(self::PER_PAGE)
                ->withQueryString();
        }

        return view('dosen.content.index', [
            'courses' => $courses,
            'selectedCourse' => $selectedCourse,
            'tab' => $tab,
            'search' => $search,
            'materials' => $materials,
            'quizzes' => $quizzes,
        ]);
    }
}
