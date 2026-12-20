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

    /*
    | Email penerima tiket bantuan. Isi dengan alamat Gmail ASLI (boleh lebih dari satu,
    | pisahkan dengan koma). Bila kosong, dipakai email Admin/Super Admin dari database
    | (alamat berakhiran .test / .local dilewati karena bukan email sungguhan).
    */
    'tiket_email_admin' => array_values(array_filter(array_map('trim', explode(',', (string) env('TIKET_EMAIL_ADMIN', ''))))),
    'tiket_email_super_admin' => array_values(array_filter(array_map('trim', explode(',', (string) env('TIKET_EMAIL_SUPER_ADMIN', ''))))),
];
