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

];
