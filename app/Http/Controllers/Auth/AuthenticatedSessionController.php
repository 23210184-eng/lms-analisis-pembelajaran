<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        /** @var User $user */
        $user = $request->user();

        $intended = $request->session()->get('url.intended');

        if ($intended !== null && $this->intendedBelongsToAnotherRole($user, $intended)) {
            $request->session()->forget('url.intended');

            return redirect(route('dashboard', absolute: false))
                ->with('status', 'Anda masuk sebagai '.$user->roleLabel());
        }

        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }

    /**
     * Periksa apakah URL yang diminta sebelum login hanya boleh diakses
     * oleh peran lain (misalnya mahasiswa membuka /dosen/... atau
     * dosen membuka /mahasiswa/...).
     */
    private function intendedBelongsToAnotherRole(User $user, string $intended): bool
    {
        $path = parse_url($intended, PHP_URL_PATH) ?: '';

        if ($user->isDosen()) {
            return str_starts_with($path, '/mahasiswa/');
        }

        return str_starts_with($path, '/dosen/');
    }
}
