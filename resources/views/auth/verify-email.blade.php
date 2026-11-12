<x-guest-layout>
    <h1 class="text-[26px] font-extrabold leading-tight">Verifikasi email</h1>
    <p class="mb-5 mt-2 text-[13px] text-lms-muted">Sebelum melanjutkan, buka tautan verifikasi yang kami kirim ke emailmu. Jika belum menerimanya, kirim ulang tautan di bawah.</p>
    @if (session('status') == 'verification-link-sent')
        <div role="status" class="mb-4 rounded-control border border-[#B5DDD3] bg-[#DDF1EC] p-3 text-sm text-lms-accent-ink">Tautan verifikasi baru telah dikirim ke alamat email yang kamu daftarkan.</div>
    @endif
    <div class="grid gap-2">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <x-primary-button class="w-full">Kirim ulang email verifikasi</x-primary-button>
        </form>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="inline-flex min-h-[44px] w-full items-center justify-center rounded-control border border-lms-border bg-white px-4 text-sm font-semibold text-lms-text focus:outline-none focus:ring-2 focus:ring-lms-accent">Keluar</button>
        </form>
    </div>
</x-guest-layout>
