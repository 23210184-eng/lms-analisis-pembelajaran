<section class="space-y-4">
    <header>
        <h2 class="text-lg font-extrabold text-lms-text">Hapus akun</h2>
        <p class="mt-1 text-[13px] text-lms-muted">Penghapusan akun bersifat permanen. Masukkan kata sandi untuk mengonfirmasi tindakan ini.</p>
    </header>
    @if ($errors->userDeletion->has('account'))
        <x-alert variant="error">{{ $errors->userDeletion->first('account') }}</x-alert>
    @endif
    <form id="profile-destroy-form" method="post" action="{{ route('profile.destroy') }}" class="max-w-xl space-y-3">
        @csrf
        @method('delete')
        <div>
            <x-input-label for="delete_account_password" value="Kata sandi" />
            <x-text-input id="delete_account_password" name="password" type="password" class="mt-1 block w-full" autocomplete="current-password" />
            <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-1" />
        </div>
        <x-confirm-dialog form-id="profile-destroy-form" title="Hapus akun?" description="Akun dan data terkait akan dihapus secara permanen." confirm-label="Ya, hapus akun">
            <button type="submit" x-on:click.prevent="openDialog($event)" class="inline-flex min-h-[44px] items-center justify-center rounded-control bg-[#7A1F10] px-4 py-2.5 text-sm font-semibold text-white focus:outline-none focus:ring-2 focus:ring-[#7A1F10] focus:ring-offset-2">Hapus akun</button>
        </x-confirm-dialog>
    </form>
</section>
