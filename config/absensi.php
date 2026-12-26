<?php

return [
    'jam_buka' => '06:00',        // absen masuk mulai dibuka
    'jam_tutup' => '23:59',       // absen masuk ditutup
    'batas_terlambat' => '07:30', // masuk setelah jam ini = terlambat
    'batas_pembatalan_hari' => 7,
'batas_koreksi_hari' => 3,
    'hari_kerja'  => [1, 2, 3, 4, 5], // 1 = Senin ... 7 = Minggu
    'hari_libur'  => [
        // contoh: '2026-12-25',
    ],
];
