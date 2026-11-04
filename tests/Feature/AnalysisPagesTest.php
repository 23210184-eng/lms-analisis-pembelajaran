<?php

use App\Models\User;

beforeEach(function () {
    $this->seed();
});

it('renders student analysis and progress pages', function () {
    $student = User::where('email', 'andi@lms.test')->firstOrFail();

    $this->actingAs($student)->get(route('mahasiswa.analysis'))->assertOk();
    $this->actingAs($student)->get(route('mahasiswa.progress'))->assertOk();
});

it('renders lecturer class analysis page', function () {
    $dosen = User::where('email', 'budi@lms.test')->firstOrFail();

    $this->actingAs($dosen)->get(route('dosen.analysis.index'))->assertOk();
});

it('renders student dashboard with summary, recommendations, and achievements', function () {
    $student = User::where('email', 'andi@lms.test')->firstOrFail();

    $this->actingAs($student)
        ->get(route('mahasiswa.dashboard'))
        ->assertOk()
        ->assertSee('Mata Kuliah Diikuti')
        ->assertSee('Kuis Selesai')
        ->assertSee('Rata-rata Nilai')
        ->assertSee('Kompetensi Dikuasai')
        ->assertSee('Rekomendasi Belajar')
        ->assertSee('Capaian Mata Kuliah')
        ->assertSee('Riwayat Kuis Terbaru');
});

it('renders lecturer dashboard', function () {
    $dosen = User::where('email', 'budi@lms.test')->firstOrFail();

    $this->actingAs($dosen)
        ->get(route('dosen.dashboard'))
        ->assertOk()
        ->assertSee('Dashboard Dosen')
        ->assertSee('Mata Kuliah yang Saya Ampu')
        ->assertSee('Buka Mata Kuliah');
});
