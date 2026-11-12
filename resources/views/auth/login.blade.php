<x-guest-layout>
    <h1 class="text-[26px] font-extrabold leading-tight">Masuk</h1>
    <p class="mb-5 mt-2 text-[13px] text-lms-muted">Satu halaman masuk untuk dosen dan mahasiswa. Peran dikenali otomatis dari akunmu.</p>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf
        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" class="mt-1 block w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>
        <div>
            <x-input-label for="password" value="Kata sandi" />
            <x-text-input id="password" class="mt-1 block w-full" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>
        <label for="remember_me" class="flex min-h-[44px] cursor-pointer items-center gap-2 text-sm text-lms-muted">
            <input id="remember_me" type="checkbox" class="size-4 rounded border-lms-border text-lms-accent focus:ring-2 focus:ring-lms-accent" name="remember">
            <span>Ingat saya</span>
        </label>
        <x-primary-button class="w-full">Masuk</x-primary-button>
    </form>
    <nav class="mt-3 grid gap-1 text-center">
        @if (Route::has('password.request'))
            <a class="inline-flex min-h-[44px] items-center justify-center text-sm font-semibold text-lms-accent-ink focus:outline-none focus:ring-2 focus:ring-lms-accent" href="{{ route('password.request') }}">Lupa kata sandi?</a>
        @endif
        <a class="inline-flex min-h-[44px] items-center justify-center text-sm font-semibold text-lms-accent-ink focus:outline-none focus:ring-2 focus:ring-lms-accent" href="{{ route('register') }}">Belum punya akun? Daftar</a>
    </nav>
</x-guest-layout>
