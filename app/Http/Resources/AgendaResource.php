<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AgendaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id_agenda'         => $this->id_agenda,
            'tanggal'           => $this->tanggal->format('Y-m-d'),
            'jenis_materi'      => $this->jenis_materi,
            'materi'            => $this->materi,
            'catatan'           => $this->catatan,
            'status'            => $this->status,
            'catatan_perbaikan' => $this->catatan_perbaikan,
            'jadwal' => $this->whenLoaded('jadwal', fn () => [
                'id_jadwal'      => $this->jadwal->id_jadwal,
                'hari'           => $this->jadwal->hari,
                'jam_ke_mulai'   => $this->jadwal->jam_ke_mulai,
                'jam_ke_selesai' => $this->jadwal->jam_ke_selesai,
                'kelas'          => $this->jadwal->kelas?->nama_kelas,
                'mapel'          => $this->jadwal->mapel?->nama_mapel,
            ]),
            'guru_pengisi' => $this->whenLoaded('guruPengisi', fn () => $this->guruPengisi->nama_guru),
            'jumlah_presensi' => $this->whenCounted('presensi'),
            'jumlah_lampiran' => $this->whenCounted('lampiran'),
            'dibuat_pada'     => $this->created_at?->toIso8601String(),
        ];
    }
}