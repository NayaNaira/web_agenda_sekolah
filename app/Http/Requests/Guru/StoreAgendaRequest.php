<?php

namespace App\Http\Requests\Guru;

use App\Models\Agenda;
use App\Models\JadwalPelajaran;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Carbon\Carbon;

class StoreAgendaRequest extends FormRequest
{
    private const HARI = [
        1 => 'Senin',
        2 => 'Selasa',
        3 => 'Rabu',
        4 => 'Kamis',
        5 => 'Jumat',
        6 => 'Sabtu',
    ];

    /**
     * Menentukan apakah pengguna boleh mengirim request.
     * Akses juga dibatasi middleware auth:sanctum dan role:Guru Pengajar.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Aturan validasi input.
     */
    public function rules(): array
    {
        return [
            'id_jadwal' => [
                'required',
                'integer',
                'exists:jadwal_pelajaran,id_jadwal',
            ],

            'tanggal' => [
                'required',
                'date_format:Y-m-d',
                'before_or_equal:today',
            ],

            'jenis_materi' => [
                'nullable',
                'in:Teori,Praktik,Lainnya',
            ],

            'materi' => [
                'required',
                'string',
                'max:5000',
            ],

            'catatan' => [
                'nullable',
                'string',
                'max:5000',
            ],
        ];
    }

    /**
     * Pesan validasi khusus.
     */
    public function messages(): array
    {
        return [
            'id_jadwal.required' => 'Jadwal pelajaran wajib dipilih.',
            'id_jadwal.exists' => 'Jadwal pelajaran tidak ditemukan.',

            'tanggal.required' => 'Tanggal agenda wajib diisi.',
            'tanggal.date_format' => 'Format tanggal tidak valid.',
            'tanggal.before_or_equal' => 'Agenda tidak boleh diisi untuk tanggal yang belum terjadi.',

            'jenis_materi.in' => 'Jenis materi yang dipilih tidak valid.',

            'materi.required' => 'Materi pembelajaran wajib diisi.',
            'materi.max' => 'Materi pembelajaran maksimal 5000 karakter.',

            'catatan.max' => 'Catatan maksimal 5000 karakter.',
        ];
    }

    /**
     * Validasi tambahan setelah aturan utama berhasil.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $v) {

            // Hentikan pemeriksaan lanjutan jika validasi dasar gagal.
            if ($v->errors()->isNotEmpty()) {
                return;
            }

            // Ambil data guru dari akun yang sedang login.
            $guru = $this->user()->guru;

            if (!$guru) {
                $v->errors()->add(
                    'id_jadwal',
                    'Akun ini belum terhubung dengan data guru.'
                );

                return;
            }

            // Ambil jadwal yang dipilih.
            $jadwal = JadwalPelajaran::find($this->id_jadwal);

            if (!$jadwal) {
                $v->errors()->add(
                    'id_jadwal',
                    'Jadwal pelajaran tidak ditemukan.'
                );

                return;
            }

            $tanggal = Carbon::parse($this->tanggal);

            // Pastikan jadwal masih aktif.
            if (!$jadwal->status_aktif) {
                $v->errors()->add(
                    'id_jadwal',
                    'Jadwal ini sudah tidak aktif.'
                );

                return;
            }

            // Guru pemilik jadwal atau guru pengganti yang tercatat.
            $berhak = $jadwal->id_guru === $guru->id_guru
                || $jadwal->kehadiranGuru()
                    ->whereDate('tanggal', $tanggal)
                    ->where('id_guru_aktual', $guru->id_guru)
                    ->exists();

            if (!$berhak) {
                $v->errors()->add(
                    'id_jadwal',
                    'Anda tidak berhak mengisi agenda untuk jadwal ini.'
                );

                return;
            }

            // Pastikan tanggal sesuai dengan hari jadwal.
            $namaHari = self::HARI[$tanggal->dayOfWeekIso] ?? null;

            if ($namaHari !== $jadwal->hari) {
                $v->errors()->add(
                    'tanggal',
                    "Tanggal ini bukan hari {$jadwal->hari} sesuai jadwal."
                );
            }

            // Pastikan tanggal berada dalam masa berlaku jadwal.
            if (
                $tanggal->lt(Carbon::parse($jadwal->berlaku_mulai))
                || (
                    $jadwal->berlaku_sampai
                    && $tanggal->gt(Carbon::parse($jadwal->berlaku_sampai))
                )
            ) {
                $v->errors()->add(
                    'tanggal',
                    'Tanggal berada di luar masa berlaku jadwal.'
                );
            }

            // Cegah agenda ganda untuk jadwal dan tanggal yang sama.
            $agendaSudahAda = Agenda::where(
                'id_jadwal',
                $jadwal->id_jadwal
            )
                ->whereDate('tanggal', $tanggal)
                ->exists();

            if ($agendaSudahAda) {
                $v->errors()->add(
                    'tanggal',
                    'Agenda untuk jadwal dan tanggal ini sudah ada.'
                );
            }
        });
    }
}
