<?php

namespace App\Support;

use App\Models\JadwalPelajaran;

class JadwalRules
{
    /** Cegah jadwal aktif yang bentrok untuk kelas yang sama atau guru yang sama. */
    public static function bentrok(array $d, ?int $id = null): array
    {
        if (empty($d['status_aktif'])) {
            return [];
        }

        $errors = [];
        foreach (['id_kelas' => 'Kelas', 'id_guru' => 'Guru'] as $col => $label) {
            $q = JadwalPelajaran::query()
                ->where('status_aktif', true)
                ->where('id_tahun_ajaran', $d['id_tahun_ajaran'])
                ->where($col, $d[$col])
                ->where('hari', $d['hari'])
                ->where('jam_ke_mulai', '<=', $d['jam_ke_selesai'])
                ->where('jam_ke_selesai', '>=', $d['jam_ke_mulai'])
                ->where('berlaku_mulai', '<=', $d['berlaku_sampai'] ?? '9999-12-31')
                ->where(fn ($w) => $w->whereNull('berlaku_sampai')
                    ->orWhere('berlaku_sampai', '>=', $d['berlaku_mulai']));

            if ($id) {
                $q->where('id_jadwal', '!=', $id);
            }
            if ($q->exists()) {
                $errors[$col] = "$label sudah memiliki jadwal aktif yang bentrok pada hari, jam pelajaran, dan periode tersebut.";
            }
        }

        return $errors;
    }
}
