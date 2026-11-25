<?php

namespace App\Http\Controllers\Auth;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * Pendaftaran publik selalu menghasilkan mahasiswa. Akun dosen hanya bisa
     * dibuat lewat kode undangan yang sah; field "role" dari request tidak
     * pernah dipercaya.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'string', Password::defaults(), 'confirmed'],
            'lecturer_invite_code' => ['nullable', 'string', 'max:255'],
        ], [
            'password.required' => 'Kata sandi wajib diisi.',
            'password.string' => 'Kata sandi tidak valid.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $role = UserRole::Mahasiswa;

        if ($request->filled('lecturer_invite_code') && ! $this->hasValidLecturerInviteCode($request)) {
            throw ValidationException::withMessages([
                'lecturer_invite_code' => 'Kode undangan dosen tidak valid.',
            ]);
        }

        if ($request->filled('lecturer_invite_code')) {
            $role = UserRole::Dosen;
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $role->value,
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }

    /**
     * Bandingkan kode undangan yang dikirim dengan kode pada konfigurasi
     * secara konstan waktu (hash_equals) tanpa pernah menampilkan nilainya.
     */
    private function hasValidLecturerInviteCode(Request $request): bool
    {
        $configuredCode = trim((string) config('lms.lecturer_invite_code'));

        if ($configuredCode === '') {
            return false;
        }

        return hash_equals($configuredCode, trim((string) $request->input('lecturer_invite_code')));
    }
}
