<!DOCTYPE html>
<html lang="id">
<body style="margin:0;padding:24px;background:#f4f7fb;font-family:Arial,Helvetica,sans-serif;color:#0f2a5c;">
    <div style="max-width:480px;margin:0 auto;background:#ffffff;border-radius:16px;padding:32px;">
        <p style="font-size:12px;font-weight:bold;letter-spacing:1px;color:#0066ff;margin:0 0 8px;">E-AGENDA &middot; SMK INOVASI MANDIRI</p>
        <h1 style="font-size:20px;margin:0 0 16px;">Permintaan reset password</h1>

        <p style="font-size:14px;line-height:1.6;color:#475569;margin:0 0 16px;">
            <strong>{{ $pemohon->nama_lengkap }}</strong> ({{ $pemohon->email }}) meminta reset password.
            Jika permintaan ini benar, teruskan kode berikut kepada yang bersangkutan.
        </p>

        <div style="text-align:center;font-size:34px;font-weight:bold;letter-spacing:10px;background:#eef5ff;border-radius:12px;padding:18px 0;margin:0 0 16px;">{{ $kode }}</div>

        <p style="font-size:13px;line-height:1.6;color:#64748b;margin:0;">
            Kode berlaku {{ $menit }} menit dan hanya bisa dipakai satu kali. Abaikan email ini bila Anda tidak mengetahui permintaan tersebut, dan jangan membagikan kode kepada orang lain.
        </p>
    </div>
</body>
</html>
