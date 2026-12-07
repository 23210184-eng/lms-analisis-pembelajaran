<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Course;
use App\Models\User;
use App\Services\AdminActivityLogger;
use App\Services\SystemSettingService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AdminPanelController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard', [
            'userCount' => User::count(),
            'studentCount' => User::where('role', 'mahasiswa')->count(),
            'lecturerCount' => User::where('role', 'dosen')->count(),
            'adminCount' => User::where('role', 'admin')->count(),
            'courseCount' => Course::count(),
            'recentLogs' => ActivityLog::with('user')
                ->where('action', 'like', 'admin.%')
                ->latest()
                ->take(8)
                ->get(),
        ]);
    }

    // =========================
    // KELOLA PENGGUNA
    // =========================

    public function users(Request $request)
    {
        $query = User::query();

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        return view('admin.users', [
            'users' => $query->latest()->paginate(15)->withQueryString(),
        ]);
    }

    public function storeUser(
        Request $request,
        AdminActivityLogger $logger
    ) {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'role' => ['required', Rule::in(['admin', 'dosen', 'mahasiswa'])],
        ]);

        $user = new User();

        $user->forceFill([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => $data['role'],
            'email_verified_at' => now(),
        ])->save();

        $logger->record(
            $request,
            'user.created',
            "Admin menambahkan pengguna {$user->name} dengan peran {$user->role}."
        );

        return back()->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function updateUser(
        Request $request,
        User $user,
        AdminActivityLogger $logger
    ) {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'role' => ['required', Rule::in(['admin', 'dosen', 'mahasiswa'])],
            'password' => ['nullable', 'confirmed', Password::defaults()],
        ]);

        if (
            $request->user()->id === $user->id
            && $data['role'] !== 'admin'
        ) {
            return back()->withErrors([
                'role' => 'Kamu tidak dapat mengubah peran admin yang sedang digunakan.',
            ]);
        }

        if (
            $user->role === 'admin'
            && $data['role'] !== 'admin'
            && User::where('role', 'admin')->count() <= 1
        ) {
            return back()->withErrors([
                'role' => 'Tidak dapat mengubah peran admin terakhir.',
            ]);
        }

        $oldRole = $user->role;

        $user->forceFill([
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => $data['role'],
        ]);

        if (! empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }

        $user->save();

        $logger->record(
            $request,
            'user.updated',
            "Admin memperbarui pengguna {$user->name}. Peran: {$oldRole} menjadi {$user->role}."
        );

        return back()->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function destroyUser(
        Request $request,
        User $user,
        AdminActivityLogger $logger
    ) {
        if ($request->user()->id === $user->id) {
            return back()->withErrors([
                'user' => 'Kamu tidak dapat menghapus akun yang sedang digunakan.',
            ]);
        }

        if (
            $user->role === 'admin'
            && User::where('role', 'admin')->count() <= 1
        ) {
            return back()->withErrors([
                'user' => 'Admin terakhir tidak dapat dihapus.',
            ]);
        }

        $name = $user->name;

        $logger->record(
            $request,
            'user.deleted',
            "Admin menghapus pengguna {$name}."
        );

        $user->delete();

        return back()->with('success', 'Pengguna berhasil dihapus.');
    }

    // =========================
    // KELOLA MATA KULIAH
    // =========================

    public function courses()
    {
        return view('admin.courses', [
            'courses' => Course::with('lecturer')
                ->withCount(['topics', 'students', 'assignments'])
                ->latest()
                ->paginate(15),

            'lecturers' => User::where('role', 'dosen')
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function storeCourse(
        Request $request,
        AdminActivityLogger $logger
    ) {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:50', 'unique:courses,code'],
            'name' => ['required', 'string', 'max:255'],
            'lecturer_id' => [
                'nullable',
                Rule::exists('users', 'id')->where('role', 'dosen'),
            ],
        ]);

        $course = Course::create($data);

        $logger->record(
            $request,
            'course.created',
            "Admin menambahkan mata kuliah {$course->name}.",
            $course->id
        );

        return back()->with('success', 'Mata kuliah berhasil ditambahkan.');
    }

    public function updateCourse(
        Request $request,
        Course $course,
        AdminActivityLogger $logger
    ) {
        $data = $request->validate([
            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('courses', 'code')->ignore($course->id),
            ],
            'name' => ['required', 'string', 'max:255'],
            'lecturer_id' => [
                'nullable',
                Rule::exists('users', 'id')->where('role', 'dosen'),
            ],
        ]);

        $course->update($data);

        $logger->record(
            $request,
            'course.updated',
            "Admin memperbarui mata kuliah {$course->name}.",
            $course->id
        );

        return back()->with('success', 'Mata kuliah berhasil diperbarui.');
    }

    public function destroyCourse(
        Request $request,
        Course $course,
        AdminActivityLogger $logger
    ) {
        $course->loadCount(['topics', 'students', 'assignments']);

        if (
            $course->topics_count > 0
            || $course->students_count > 0
            || $course->assignments_count > 0
        ) {
            return back()->withErrors([
                'course' => 'Mata kuliah tidak dapat dihapus karena masih memiliki topik, mahasiswa terdaftar, atau tugas. Kosongkan data terkait terlebih dahulu.',
            ]);
        }

        $name = $course->name;

        $logger->record(
            $request,
            'course.deleted',
            "Admin menghapus mata kuliah {$name}."
        );

        $course->delete();

        return back()->with('success', 'Mata kuliah berhasil dihapus.');
    }

    // =========================
    // PENGATURAN SISTEM
    // =========================

    public function settings(SystemSettingService $settings)
    {
        $settings->initializeDefaults();

        return view('admin.settings', [
            'settings' => $settings->all(),
        ]);
    }

    public function updateSettings(
        Request $request,
        SystemSettingService $settings,
        AdminActivityLogger $logger
    ) {
        $data = $request->validate([
            'weak_threshold' => ['required', 'integer', 'min:0', 'max:100'],
            'mastered_threshold' => ['required', 'integer', 'min:1', 'max:100'],
        ]);

        if ($data['weak_threshold'] >= $data['mastered_threshold']) {
            return back()->withErrors([
                'mastered_threshold' => 'Ambang batas penguasaan harus lebih tinggi daripada ambang batas lemah.',
            ])->withInput();
        }

        $settings->save($data, $request->user());

        $logger->record(
            $request,
            'settings.updated',
            "Admin mengubah ambang batas rekomendasi: lemah di bawah {$data['weak_threshold']} dan dikuasai mulai {$data['mastered_threshold']}."
        );

        return back()->with('success', 'Pengaturan sistem berhasil disimpan.');
    }

    // =========================
    // LOG SISTEM
    // =========================

    public function logs(Request $request)
    {
        $query = ActivityLog::with('user')
            ->where('action', 'like', 'admin.%');

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();

            $query->where(function ($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                    ->orWhere('action', 'like', "%{$search}%");
            });
        }

        return view('admin.logs', [
            'logs' => $query->latest()->paginate(30)->withQueryString(),
        ]);
    }
}
