<?php

namespace App\Http\Requests\Guru;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAgendaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'jenis_materi' => ['sometimes', 'in:Teori,Praktik,Lainnya'],
            'materi'       => ['sometimes', 'required', 'string', 'max:5000'],
            'catatan'      => ['sometimes', 'nullable', 'string', 'max:5000'],
        ];
    }
}