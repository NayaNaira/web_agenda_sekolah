<?php

return [
    /*
    | Nomor WhatsApp admin sekolah untuk tautan "Hubungi admin sekolah" di halaman
    | login. Format internasional tanpa tanda + (contoh: 6281234567890).
    | Kosongkan bila tidak dipakai.
    */
    'kontak_admin_wa' => env('KONTAK_ADMIN_WA'),

    /*
    | Masa berlaku OTP lupa password (menit) dan batas salah input kode.
    */
    'otp_menit' => (int) env('OTP_MENIT', 15),
    'otp_maks_percobaan' => (int) env('OTP_MAKS_PERCOBAAN', 5),
];
