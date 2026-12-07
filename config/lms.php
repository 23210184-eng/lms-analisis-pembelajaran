<?php

return [
    'strong_score'  => 75,  // topik Kuat, target nilai, status Aman
    'weak_score'    => 60,  // topik Lemah dan batas lulus
    'min_progress'  => 60,  // progres minimal untuk status Aman
    'risk_progress' => 30,  // progres di bawah ini = Berisiko
    'inactive_days' => 7,   // hari tidak login dianggap pasif
    'decline_drop'  => 10,  // penurunan nilai (poin) yang memicu pesan tren
];
