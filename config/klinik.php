<?php

// Nilai tetap klinik: cukup di config, tidak perlu tabel pengaturan.
return [
    'nama' => env('KLINIK_NAMA', 'Klinik Dental Drg. Margareth'),
    'whatsapp' => env('KLINIK_WHATSAPP'), // PLACEHOLDER: nomor resmi klinik belum diisi client
    'alamat' => env('KLINIK_ALAMAT'), // PLACEHOLDER: alamat resmi klinik belum diisi client
    'durasi_slot_menit' => 60,
    'buffer_antar_pasien_menit' => 0,
    'min_booking_jam_sebelum' => 2,
    'maks_booking_hari_ke_depan' => 30,

    // Jadwal praktik statis (0=Minggu .. 6=Sabtu): [jam_mulai, jam_selesai].
    // Slot terakhir mulai 1 jam sebelum jam_selesai (durasi slot 60 menit).
    'jadwal_praktik' => [
        1 => ['09:00', '17:00'], // Senin
        2 => ['09:00', '17:00'], // Selasa
        3 => ['09:00', '17:00'], // Rabu
        4 => ['09:00', '17:00'], // Kamis
        5 => ['09:00', '17:00'], // Jumat
        6 => ['09:00', '17:00'], // Sabtu
    ],

    // Tanggal klinik libur di luar jadwal mingguan (format Y-m-d).
    'jadwal_libur' => [
        // '2026-12-25',
    ],
];
