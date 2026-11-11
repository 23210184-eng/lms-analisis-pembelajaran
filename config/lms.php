<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Ambang Batas Penguasaan Kompetensi
    |--------------------------------------------------------------------------
    |
    | Nilai persentase minimum (0-100) untuk menentukan status penguasaan.
    | - mastered: persentase >= nilai ini dianggap "Dikuasai".
    | - practice: persentase >= nilai ini (dan < mastered) dianggap "Perlu Latihan".
    | - Di bawah practice dianggap "Belum Dikuasai".
    |
    */

    'mastery' => [
        'mastered' => (int) env('LMS_MASTERY_MASTERED', 80),
        'practice' => (int) env('LMS_MASTERY_PRACTICE', 60),
    ],

    /*
    |--------------------------------------------------------------------------
    | Label Status
    |--------------------------------------------------------------------------
    */

    'status_labels' => [
        'mastered' => 'Dikuasai',
        'practice' => 'Perlu Latihan',
        'not_mastered' => 'Belum Dikuasai',
    ],

    /*
    |--------------------------------------------------------------------------
    | Kode Undangan Dosen
    |--------------------------------------------------------------------------
    |
    | Kode rahasia yang memungkinkan pendaftaran akun dosen dari halaman
    | registrasi publik. Jika kosong, registrasi dosen dinonaktifkan
    | sepenuhnya dan akun dosen hanya bisa dibuat lewat perintah
    | artisan "lms:create-lecturer".
    |
    */

    'lecturer_invite_code' => env('LMS_LECTURER_INVITE_CODE'),

];
