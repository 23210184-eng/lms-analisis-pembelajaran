<x-guest-layout>
    <h1 class="text-[26px] font-extrabold leading-tight">Daftar sebagai mahasiswa</h1>
    <p class="mb-5 mt-2 text-[13px] text-lms-muted">Akun baru otomatis berperan mahasiswa.</p>
    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf
        <div>
            <x-input-label for="name" value="Nama" />
            <x-text-input id="name" class="mt-1 block w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-1" />
        </div>
        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" class="mt-1 block w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>
        <div>
            <x-input-label for="password" value="Kata sandi" />
            <x-text-input id="password" class="mt-1 block w-full" type="password" name="password" required autocomplete="new-password" />
            <p class="mt-1 text-[13px] text-lms-muted">Gunakan minimal 8 karakter.</p>
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>
        <div>
            <x-input-label for="password_confirmation" value="Ulangi kata sandi" />
            <x-text-input id="password_confirmation" class="mt-1 block w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
        </div>
        <div>
            <x-input-label for="lecturer_invite_code" value="Kode undangan dosen (opsional)" />
            <x-text-input id="lecturer_invite_code" class="mt-1 block w-full" type="text" name="lecturer_invite_code" :value="old('lecturer_invite_code')" autocomplete="off" />
            <p class="mt-1 text-[13px] text-lms-muted">Kosongkan jika kamu mahasiswa</p>
            <x-input-error :messages="$errors->get('lecturer_invite_code')" class="mt-1" />
        </div>
        <x-primary-button class="w-full">Daftar</x-primary-button>
    </form>
    <a class="mt-2 inline-flex min-h-[44px] w-full items-center justify-center text-sm font-semibold text-lms-accent-ink focus:outline-none focus:ring-2 focus:ring-lms-accent" href="{{ route('login') }}">Sudah punya akun? Masuk</a>
</x-guest-layout>
