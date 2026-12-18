<?php

namespace App\Support;

use App\Models\Agenda;
use App\Models\JadwalPelajaran;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;

/**
 * Aturan bisnis agenda untuk panel Super Admin (form tambah/ubah dan impor Excel).
 * Mengikuti aturan yang sama dengan pengisian agenda oleh guru, kecuali soal
 * kepemilikan jadwal: Super Admin boleh mengisi atas nama guru mana pun.
 */
class AgendaRules
{
    public const HARI = [1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu', 7 => 'Minggu'];

    /** Aturan lintas-kolom: hari sesuai jadwal, masa berlaku, dan tidak ada agenda ganda. */
    public static function periksa(array $d, ?int $ignoreId = null): array
    {
        $jadwal = JadwalPelajaran::find($d['id_jadwal'] ?? null);
        if (! $jadwal || empty($d['tanggal'])) {
            return [];
        }

        $tanggal = Carbon::parse($d['tanggal'])->startOfDay();
        $errors = [];

        $hari = self::HARI[$tanggal->dayOfWeekIso];
        if ($hari !== $jadwal->hari) {
            $errors['tanggal'] = "Tanggal ini bukan hari {$jadwal->hari} sesuai jadwal.";
        } elseif ($tanggal->lt(Carbon::parse($jadwal->berlaku_mulai)->startOfDay())
            || ($jadwal->berlaku_sampai && $tanggal->gt(Carbon::parse($jadwal->berlaku_sampai)->startOfDay()))) {
            $errors['tanggal'] = 'Tanggal berada di luar masa berlaku jadwal.';
        } else {
            $q = Agenda::where('id_jadwal', $jadwal->id_jadwal)->whereDate('tanggal', $tanggal);
            if ($ignoreId) {
                $q->where('id_agenda', '!=', $ignoreId);
            }
            if ($q->exists()) {
                $errors['tanggal'] = 'Agenda untuk jadwal dan tanggal ini sudah ada.';
            }
        }

        return $errors;
    }

    /**
     * Impor: tentukan id_jadwal dari Tanggal + Kode Kelas + Kode Mapel (+ JP Mulai bila
     * ada lebih dari satu jadwal pada hari itu). Dipanggil oleh ExcelImport.
     *
     * @param  array  $data     kolom biasa hasil konversi baris
     * @param  array  $virtual  kolom bantu (kode_kelas, kode_mapel, jp_mulai)
     */
    public static function resolve(array $data, array $virtual): array
    {
        $gagal = fn (string $key, string $pesan) => throw ValidationException::withMessages([$key => $pesan]);

        $tanggal = $data['tanggal'] ?? null;
        if (! is_string($tanggal) || ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal) || ! strtotime($tanggal)) {
            $gagal('tanggal', 'Tanggal bukan tanggal yang valid (contoh: 31/12/2026).');
        }

        $hari = self::HARI[Carbon::parse($tanggal)->dayOfWeekIso];

        $jadwal = JadwalPelajaran::query()
            ->where('hari', $hari)
            ->whereDate('berlaku_mulai', '<=', $tanggal)
            ->where(fn ($w) => $w->whereNull('berlaku_sampai')->orWhereDate('berlaku_sampai', '>=', $tanggal))
            ->whereHas('kelas', fn ($k) => $k->where('kode_kelas', $virtual['kode_kelas'] ?? null))
            ->whereHas('mapel', fn ($m) => $m->where('kode_mapel', $virtual['kode_mapel'] ?? null))
            ->when(($virtual['jp_mulai'] ?? null) !== null, fn ($q) => $q->where('jam_ke_mulai', (int) $virtual['jp_mulai']))
            ->get();

        if ($jadwal->count() > 1) {
            $jadwal = $jadwal->where('status_aktif', true);
        }

        if ($jadwal->isEmpty()) {
            $gagal('id_jadwal', "Tidak ada jadwal {$virtual['kode_mapel']} untuk kelas {$virtual['kode_kelas']} pada hari {$hari} di tanggal tersebut.");
        }
        if ($jadwal->count() > 1) {
            $gagal('id_jadwal', "Ada beberapa jadwal pada hari {$hari}. Isi kolom JP Mulai agar jadwalnya tepat.");
        }

        $data['id_jadwal'] = $jadwal->first()->getKey();

        return $data;
    }
}
