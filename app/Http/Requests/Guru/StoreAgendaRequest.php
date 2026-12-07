<?php

namespace App\Http\Requests\Guru;

use App\Models\Agenda;
use App\Models\JadwalPelajaran;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;

class StoreAgendaRequest extends FormRequest
{
    private const HARI = [1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu'];

    public function authorize(): bool
    {
        return true; // akses dibatasi middleware auth + role
    }

    public function rules(): array
    {
        return [
            'id_jadwal'    => ['required', 'integer', 'exists:jadwal_pelajaran,id_jadwal'],
            'tanggal'      => ['required', 'date_format:Y-m-d', 'before_or_equal:today'],
            'jenis_materi' => ['nullable', 'in:Teori,Praktik,Lainnya'],
            'materi'       => ['required', 'string', 'max:5000'],
            'catatan'      => ['nullable', 'string', 'max:5000'],
        ];
    }

    public function messages(): array
    {
        return [
            'tanggal.before_or_equal' => 'Agenda tidak boleh diisi untuk tanggal yang belum terjadi.',
            'materi.required'         => 'Materi pembelajaran wajib diisi.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $v) {
            if ($v->errors()->isNotEmpty()) {
                return;
            }

            $guru = $this->user()->guru;
            if (!$guru) {
                $v->errors()->add('id_jadwal', 'Akun ini belum terhubung dengan data guru.');
                return;
            }

            $jadwal  = JadwalPelajaran::find($this->id_jadwal);
            $tanggal = \Carbon\Carbon::parse($this->tanggal);

            if (!$jadwal->status_aktif) {
                $v->errors()->add('id_jadwal', 'Jadwal ini sudah tidak aktif.');
                return;
            }

            // Guru terjadwal ATAU guru pengganti yang tercatat pada tanggal itu
            $berhak = $jadwal->id_guru === $guru->id_guru
                || $jadwal->kehadiranGuru()
                    ->whereDate('tanggal', $tanggal)
                    ->where('id_guru_aktual', $guru->id_guru)
                    ->exists();

            if (!$berhak) {
                $v->errors()->add('id_jadwal', 'Anda tidak berhak mengisi agenda untuk jadwal ini.');
                return;
            }

            if (self::HARI[$tanggal->dayOfWeekIso] ?? null !== $jadwal->hari) {
                $v->errors()->add('tanggal', "Tanggal ini bukan hari {$jadwal->hari} sesuai jadwal.");
            }

            if ($tanggal->lt($jadwal->berlaku_mulai)
                || ($jadwal->berlaku_sampai && $tanggal->gt($jadwal->berlaku_sampai))) {
                $v->errors()->add('tanggal', 'Tanggal berada di luar masa berlaku jadwal.');
            }

            if (Agenda::where('id_jadwal', $jadwal->id_jadwal)->whereDate('tanggal', $tanggal)->exists()) {
                $v->errors()->add('tanggal', 'Agenda untuk jadwal dan tanggal ini sudah ada.');
            }
        });
    }
}