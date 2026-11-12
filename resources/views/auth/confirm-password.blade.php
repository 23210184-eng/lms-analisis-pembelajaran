<x-guest-layout>
    <h1 class="text-[26px] font-extrabold leading-tight">Konfirmasi kata sandi</h1>
    <p class="mb-5 mt-2 text-[13px] text-lms-muted">Halaman ini aman. Konfirmasikan kata sandimu untuk melanjutkan.</p>
    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-4">
        @csrf
        <div>
            <x-input-label for="password" value="Kata sandi" />
            <x-text-input id="password" class="mt-1 block w-full" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>
        <x-primary-button class="w-full">Konfirmasi</x-primary-button>
    </form>
</x-guest-layout>
