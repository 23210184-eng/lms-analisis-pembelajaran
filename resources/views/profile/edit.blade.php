<x-dynamic-component :component="Auth::user()->isDosen() ? 'lecturer-dashboard-layout' : 'student-dashboard-layout'">
    <div class="space-y-5">
        <x-page-header title="Profil" subtitle="Kelola informasi akun dan keamanan kata sandimu." />
        <section class="rounded-card border border-lms-border bg-white p-5 sm:p-[22px]">
            @include('profile.partials.update-profile-information-form')
        </section>
        <section class="rounded-card border border-lms-border bg-white p-5 sm:p-[22px]">
            @include('profile.partials.update-password-form')
        </section>
        <section class="rounded-card border border-lms-border bg-white p-5 sm:p-[22px]">
            @include('profile.partials.delete-user-form')
        </section>
    </div>
</x-dynamic-component>
