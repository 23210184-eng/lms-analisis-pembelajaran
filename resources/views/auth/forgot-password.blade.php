<x-guest-layout>
    <h1 class="text-[26px] font-extrabold leading-tight">Lupa kata sandi</h1>
    <p class="mb-5 mt-2 text-[13px] text-lms-muted">Masukkan email akunmu. Kami akan mengirim tautan untuk membuat kata sandi baru.</p>
    <x-auth-session-status class="mb-4" :status="session('status')" />
    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf
        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" class="mt-1 block w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>
        <x-primary-button class="w-full">Kirim tautan atur ulang kata sandi</x-primary-button>
    </form>
    <a class="mt-2 inline-flex min-h-[44px] w-full items-center justify-center text-sm font-semibold text-lms-accent-ink" href="{{ route('login') }}">Kembali ke Masuk</a>
</x-guest-layout>
