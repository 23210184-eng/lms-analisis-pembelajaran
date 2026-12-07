<?php

namespace App\Http\Controllers;

use App\Exports\CourseReportExport;
use App\Http\Controllers\Concerns\OwnsCourses;
use App\Models\Course;
use App\Services\ClassAnalysisService;
use App\Services\ClassInsightService;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class LecturerReportController extends Controller
{
    use OwnsCourses;

    public function index()
    {
        $courses = Course::query()
            ->where('lecturer_id', Auth::id())
            ->orderBy('code')
            ->get();

        return view('lecturer.reports.index', compact('courses'));
    }

    public function show(Course $course, ClassInsightService $insight)
    {
        $course = $this->authorizeCourse($course);

        return view('lecturer.reports.show', [
            'course' => $course,
            'summary' => $insight->summary($course),
            'topics' => $insight->topics($course),
            'students' => $insight->metrics($course),
        ]);
    }

    public function exportExcel(
        Course $course,
        ClassInsightService $insight
    ) {
        $course = $this->authorizeCourse($course);

        $export = new CourseReportExport(
            $course,
            $insight->summary($course),
            $insight->topics($course),
            $insight->metrics($course),
        );

        return Excel::download(
            $export,
            'laporan-' . $course->code . '.xlsx'
        );
    }

    public function print(Course $course, ClassInsightService $insight)
    {
        $course = $this->authorizeCourse($course);

        return view('lecturer.reports.print', [
            'course' => $course,
            'summary' => $insight->summary($course),
            'topics' => $insight->topics($course),
            'students' => $insight->metrics($course),
        ]);
    }
}

