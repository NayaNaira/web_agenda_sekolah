<?php

namespace App\Http\Controllers\Api\Guru;

use App\Http\Controllers\Controller;
use App\Models\Agenda;
use App\Models\LampiranAgenda;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LampiranAgendaController extends Controller
{
    /**
     * Memastikan agenda merupakan kewenangan guru yang login.
     */
    private function agendaMilikGuru(Request $request, int $id): Agenda
    {
        $idGuru = $request->user()->guru?->id_guru;

        abort_if(
            !$idGuru,
            403,
            'Akun ini belum terhubung dengan data guru.'
        );

        return Agenda::with('jadwal')
            ->where('id_agenda', $id)
            ->where(function ($query) use ($idGuru) {
                $query->where('id_guru_pengisi', $idGuru)
                    ->orWhereHas('jadwal', function ($jadwal) use ($idGuru) {
                        $jadwal->where('id_guru', $idGuru);
                    });
            })
            ->firstOrFail();
    }

    /**
     * Melihat daftar lampiran berdasarkan agenda.
     */
    public function index(Request $request, int $id)
    {
        $agenda = $this->agendaMilikGuru($request, $id);

        $lampiran = LampiranAgenda::where(
            'id_agenda',
            $agenda->id_agenda
        )
            ->orderByDesc('created_at')
            ->get()
            ->map(function ($item) {
                return [
                    'id_lampiran' => $item->id_lampiran,
                    'nama_berkas' => $item->nama_berkas,
                    'mime_type' => $item->mime_type,
                    'ukuran_byte' => $item->ukuran_byte,
                    'created_at' => $item->created_at?->toIso8601String(),
                ];
            });

        return response()->json([
            'success' => true,
            'message' => 'Daftar lampiran berhasil diambil.',
            'data' => [
                'id_agenda' => $agenda->id_agenda,
                'lampiran' => $lampiran,
            ],
        ]);
    }

    /**
     * Mengunggah lampiran baru.
     */
    public function store(Request $request, int $id)
    {
        $agenda = $this->agendaMilikGuru($request, $id);

        $validated = $request->validate([
            'file' => [
                'required',
                'file',
                'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,jpg,jpeg,png',
                'max:10240',
            ],
        ]);

        $file = $validated['file'];

        // Menyimpan file pada storage privat.
        $path = $file->store(
            "agenda/{$agenda->id_agenda}",
            'local'
        );

        if (!$path) {
            return response()->json([
                'success' => false,
                'message' => 'File gagal disimpan.',
            ], 500);
        }

        // Mengambil nama asli file dengan batas 255 karakter.
        $namaBerkas = basename(
            str_replace('\\', '/', $file->getClientOriginalName())
        );

        $namaBerkas = mb_substr($namaBerkas, 0, 255);

        try {
            $lampiran = LampiranAgenda::create([
                'id_agenda' => $agenda->id_agenda,
                'nama_berkas' => $namaBerkas,
                'path_berkas' => $path,
                'mime_type' => $file->getMimeType(),
                'ukuran_byte' => $file->getSize(),
            ]);
        } catch (\Throwable $e) {
            // Hapus file jika penyimpanan data database gagal.
            Storage::disk('local')->delete($path);

            throw $e;
        }

        return response()->json([
            'success' => true,
            'message' => 'Lampiran berhasil diunggah.',
            'data' => [
                'id_lampiran' => $lampiran->id_lampiran,
                'id_agenda' => $lampiran->id_agenda,
                'nama_berkas' => $lampiran->nama_berkas,
                'mime_type' => $lampiran->mime_type,
                'ukuran_byte' => $lampiran->ukuran_byte,
            ],
        ], 201);
    }

    /**
     * Mengunduh lampiran secara privat.
     */
    public function download(
        Request $request,
        int $id,
        int $idLampiran
    ) {
        $agenda = $this->agendaMilikGuru($request, $id);

        $lampiran = LampiranAgenda::where(
            'id_agenda',
            $agenda->id_agenda
        )->findOrFail($idLampiran);

        $disk = Storage::disk('local');

        if (!$disk->exists($lampiran->path_berkas)) {
            return response()->json([
                'success' => false,
                'message' => 'File lampiran tidak ditemukan.',
            ], 404);
        }

       $lokasiFile = $disk->path($lampiran->path_berkas);

        return response()->download(
         $lokasiFile,
         $lampiran->nama_berkas
);
    }
}
