<!DOCTYPE html>
<html lang="id">
<body style="margin:0;padding:24px;background:#f4f7fb;font-family:Arial,Helvetica,sans-serif;color:#0f2a5c;">
    <div style="max-width:520px;margin:0 auto;background:#ffffff;border-radius:16px;padding:32px;">
        <p style="font-size:12px;font-weight:bold;letter-spacing:1px;color:#0066ff;margin:0 0 8px;">E-AGENDA &middot; TIKET BANTUAN</p>
        <h1 style="font-size:20px;margin:0 0 4px;">Tiket {{ $tiket->nomor }}</h1>
        <p style="font-size:13px;color:#64748b;margin:0 0 20px;">Untuk: {{ $tiket->tujuan === 'Admin' ? 'Admin sekolah' : 'Super Admin' }} &middot; {{ $tiket->created_at?->format('d/m/Y H:i') }}</p>

        <table style="width:100%;border-collapse:collapse;font-size:14px;margin-bottom:20px;">
            <tr>
                <td style="padding:8px 0;color:#64748b;width:90px;">Dari</td>
                <td style="padding:8px 0;font-weight:bold;">{{ $tiket->nama_pengirim }}</td>
            </tr>
            <tr>
                <td style="padding:8px 0;color:#64748b;">Email</td>
                <td style="padding:8px 0;">{{ $tiket->email_pengirim }}</td>
            </tr>
            <tr>
                <td style="padding:8px 0;color:#64748b;">Akun</td>
                <td style="padding:8px 0;">{{ $tiket->id_pengguna ? 'Pengguna terdaftar (sudah masuk)' : 'Belum masuk (dari halaman login)' }}</td>
            </tr>
        </table>

        <p style="font-size:12px;font-weight:bold;color:#64748b;margin:0 0 8px;">MASALAH</p>
        <div style="font-size:14px;line-height:1.7;background:#eef5ff;border-radius:12px;padding:16px;white-space:pre-wrap;">{{ $tiket->masalah }}</div>

        <p style="font-size:12px;color:#94a3b8;margin:20px 0 0;">Balas email ini untuk menghubungi pengirim langsung.</p>
    </div>
</body>
</html>
