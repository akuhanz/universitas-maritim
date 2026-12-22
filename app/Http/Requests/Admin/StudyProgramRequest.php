<?php

namespace App\Http\Requests\Admin;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StudyProgramRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'degree' => ['required', 'string', Rule::in(['D3', 'D4', 'S1'])],
            'description' => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama program studi wajib diisi.',
            'name.max' => 'Nama program studi tidak boleh lebih dari 150 karakter.',
            'degree.required' => 'Jenjang wajib dipilih.',
            'degree.in' => 'Jenjang yang dipilih tidak valid.',
            'description.required' => 'Deskripsi program studi wajib diisi.',
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'nama program studi',
            'degree' => 'jenjang',
            'description' => 'deskripsi',
        ];
    }
}
