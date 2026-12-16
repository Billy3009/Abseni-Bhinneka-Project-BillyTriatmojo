<?php

return [
    'sekolah_lat'    => env('SEKOLAH_LAT'),
    'sekolah_lng'    => env('SEKOLAH_LNG'),
    'radius_meter'   => (int) env('SEKOLAH_RADIUS', 30),
    'jam_masuk_guru' => env('JAM_MASUK_GURU', '07:30'),
    'siswa_radius_meter' => (int) env('SISWA_RADIUS', 100),
'akurasi_maks'       => (int) env('AKURASI_MAKS', 50),
];