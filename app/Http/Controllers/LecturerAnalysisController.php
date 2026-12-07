<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\OwnsCourses;
use App\Models\Course;
use App\Models\Reminder;
use App\Models\User;
use App\Services\ClassAnalysisService;
use App\Services\ClassInsightService;
use App\Services\SystemSettingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LecturerAnalysisController extends Controller
{
    use OwnsCourses;

    public function index(ClassAnalysisService $classes)
    {
        $items = Course::query()
            ->where('lecturer_id', Auth::id())
            ->orderBy('code')
            ->get()
            ->map(fn ($course) => $classes->forCourse($course));

        return view('lecturer.analysis.index', compact('items'));
    }

    public function summary(Course $course, ClassInsightService $insight)
    {
        $this->authorizeCourse($course);

        return view('lecturer.analysis.summary', [
            'course' => $course,
            'data'   => $insight->summary($course),
        ]);
    }

    
public function topics(
    Course $course,
    ClassInsightService $insight,
    SystemSettingService $settings
) {
    $this->authorizeCourse($course);

    return view('lecturer.analysis.topics', [
        'course' => $course,
        'data' => $insight->topics($course),
        'weakThreshold' => $settings->getInt('weak_threshold'),
        'masteredThreshold' => $settings->getInt('mastered_threshold'),
    ]);
}


    public function suggestions(Course $course, ClassInsightService $insight)
{
    $this->authorizeCourse($course);

    return view('lecturer.analysis.suggestions', [
        'course' => $course,
        'data' => $insight->suggestions($course),
    ]);
}

    public function activity(Course $course, ClassInsightService $insight)
    {
        $this->authorizeCourse($course);

        return view('lecturer.analysis.activity', [
            'course' => $course,
            'data'   => $insight->activity($course),
        ]);
    }

    public function risk(Course $course, ClassInsightService $insight)
    {
        $this->authorizeCourse($course);

        return view('lecturer.analysis.risk', [
            'course' => $course,
            'data'   => $insight->risk($course),
        ]);
    }

    public function items(Course $course, ClassInsightService $insight)
    {
        $this->authorizeCourse($course);

        return view('lecturer.analysis.items', [
            'course' => $course,
            'data'   => $insight->items($course),
        ]);
    }

    public function clusters(Request $request, Course $course, ClassInsightService $insight)
    {
        $this->authorizeCourse($course);

        $k = (int) $request->query('k', 3);
        $k = in_array($k, [2, 3, 4], true) ? $k : 3;

        return view('lecturer.analysis.clusters', [
            'course' => $course,
            'data'   => $insight->clusters($course, $k),
        ]);
    }

    public function remind(Request $request, Course $course, User $user, ClassInsightService $insight)
    {
        $this->authorizeCourse($course);

        abort_unless($course->students()->where('users.id', $user->id)->exists(), 404);

        $data = $request->validate(['note' => 'nullable|string|max:300']);

        $alreadyPending = Reminder::where('course_id', $course->id)
            ->where('user_id', $user->id)
            ->whereNull('read_at')
            ->exists();

        if ($alreadyPending) {
            return back()->with('status', 'Pengingat sebelumnya belum dibaca mahasiswa, jadi tidak dikirim ulang.');
        }

        $row = $insight->metrics($course)->firstWhere('id', $user->id);
        $factors = $row ? $insight->riskFactors($row) : [];

        $message = "Halo {$user->name}, " . Auth::user()->name . " mengingatkan kamu di mata kuliah {$course->name}.";

        if ($factors) {
            $message .= "\n" . implode("\n", array_map(fn ($f) => '• ' . $f, $factors));
        }

        $message .= "\nBuka halaman Rekomendasi untuk melihat langkah belajar yang disarankan.";

        if (! empty($data['note'])) {
            $message .= "\nCatatan dosen: " . $data['note'];
        }

        Reminder::create([
            'user_id'   => $user->id,
            'course_id' => $course->id,
            'sender_id' => Auth::id(),
            'message'   => $message,
        ]);

        return back()->with('status', "Pengingat dikirim ke {$user->name}.");
    }
}
