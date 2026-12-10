<?php

namespace App\Http\Controllers\Api\Guru;

use App\Http\Controllers\Controller;
use App\Http\Requests\Guru\StoreAgendaRequest;
use App\Http\Requests\Guru\UpdateAgendaRequest;
use App\Http\Resources\AgendaResource;
use App\Models\Agenda;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AgendaController extends Controller
{
    private const RELASI = ['jadwal.kelas', 'jadwal.mapel', 'guruPengisi'];

    public function index(Request $request)
    {
        $request->validate([
            'dari'      => ['nullable', 'date_format:Y-m-d'],
            'sampai'    => ['nullable', 'date_format:Y-m-d', 'after_or_equal:dari'],
            'id_jadwal' => ['nullable', 'integer'],
            'status'    => ['nullable', 'in:Sudah Diisi,Perlu Perbaikan'],
            'per_page'  => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $agenda = $this->milikGuru($request)
            ->with(self::RELASI)
            ->withCount(['presensiSiswa as presensi_count','lampiran',])
            ->when($request->dari, fn ($q, $v) => $q->whereDate('tanggal', '>=', $v))
            ->when($request->sampai, fn ($q, $v) => $q->whereDate('tanggal', '<=', $v))
            ->when($request->id_jadwal, fn ($q, $v) => $q->where('id_jadwal', $v))
            ->when($request->status, fn ($q, $v) => $q->where('status', $v))
            ->orderByDesc('tanggal')
            ->paginate($request->integer('per_page', 15));

        return AgendaResource::collection($agenda)->additional([
            'success' => true,
            'message' => 'Daftar agenda berhasil diambil.',
        ]);
    }

    public function show(Request $request, int $id)
    {
        $agenda = $this->milikGuru($request)
            ->with(self::RELASI)
            ->withCount(['presensiSiswa as presensi_count','lampiran',])
            ->findOrFail($id);

        return (new AgendaResource($agenda))->additional([
            'success' => true,
            'message' => 'Detail agenda berhasil diambil.',
        ]);
    }

    public function store(StoreAgendaRequest $request)
    {
        $agenda = Agenda::create([
            'id_jadwal'       => $request->id_jadwal,
            'tanggal'         => $request->tanggal,
            'id_guru_pengisi' => $request->user()->guru->id_guru,
            'jenis_materi'    => $request->jenis_materi ?? 'Teori',
            'materi'          => $request->materi,
            'catatan'         => $request->catatan,
            'status'          => 'Sudah Diisi',
        ]);

        $this->catatLog($request, 'Buat', $agenda->id_agenda, null, $agenda->toArray());

        return (new AgendaResource($agenda->load(self::RELASI)))
            ->additional(['success' => true, 'message' => 'Agenda berhasil dibuat.'])
            ->response()
            ->setStatusCode(201);
    }

    public function update(UpdateAgendaRequest $request, int $id)
    {
        $agenda = $this->milikGuru($request)->findOrFail($id);
        $lama   = $agenda->only(['jenis_materi', 'materi', 'catatan', 'status']);

        $agenda->fill($request->validated());

        // Perbaikan oleh guru menutup status "Perlu Perbaikan"
        if ($agenda->status === 'Perlu Perbaikan') {
            $agenda->status = 'Sudah Diisi';
        }

        $agenda->save();

        $this->catatLog($request, 'Ubah', $agenda->id_agenda, $lama,
            $agenda->only(['jenis_materi', 'materi', 'catatan', 'status']));

        return (new AgendaResource($agenda->load(self::RELASI)))
            ->additional(['success' => true, 'message' => 'Agenda berhasil diperbarui.']);
    }

    /** Agenda yang boleh diakses guru: yang dia isi, atau dari jadwal miliknya. */
    private function milikGuru(Request $request)
    {
        $idGuru = $request->user()->guru?->id_guru;
        abort_if(!$idGuru, 403, 'Akun ini belum terhubung dengan data guru.');

        return Agenda::query()->where(function ($q) use ($idGuru) {
            $q->where('id_guru_pengisi', $idGuru)
              ->orWhereHas('jadwal', fn ($j) => $j->where('id_guru', $idGuru));
        });
    }

    private function catatLog(Request $request, string $aksi, int $idData, ?array $lama, ?array $baru): void
    {
        DB::table('log_aktivitas')->insert([
            'id_pengguna'     => $request->user()->id_pengguna,
            'modul'           => 'Agenda',
            'aksi'            => $aksi,
            'tabel_terkait'   => 'agenda',
            'id_data_terkait' => $idData,
            'data_lama'       => $lama ? json_encode($lama) : null,
            'data_baru'       => $baru ? json_encode($baru) : null,
            'alamat_ip'       => $request->ip(),
            'user_agent'      => substr((string) $request->userAgent(), 0, 500),
            'created_at'      => now(),
        ]);
    }
}