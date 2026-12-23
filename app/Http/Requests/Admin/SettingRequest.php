<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    public function rules(): array
    {
        return [
            'rector_name' => ['required', 'string', 'max:150'],
            'rector_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'sambutan' => ['required', 'string'],
            'visi' => ['required', 'string'],
            'misi' => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'rector_name.required' => 'Nama rektor wajib diisi.',
            'rector_name.max' => 'Nama rektor tidak boleh lebih dari 150 karakter.',
            'rector_photo.image' => 'Foto rektor harus berupa berkas gambar.',
            'rector_photo.mimes' => 'Foto rektor harus berformat JPG, PNG, atau WebP.',
            'rector_photo.max' => 'Ukuran foto rektor maksimal 2 MB.',
            'sambutan.required' => 'Sambutan rektor wajib diisi.',
            'visi.required' => 'Visi wajib diisi.',
            'misi.required' => 'Misi wajib diisi.',
        ];
    }

    public function attributes(): array
    {
        return [
            'rector_name' => 'nama rektor',
            'rector_photo' => 'foto rektor',
            'sambutan' => 'sambutan rektor',
            'visi' => 'visi',
            'misi' => 'misi',
        ];
    }
}
