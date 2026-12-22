<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class FacilityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama fasilitas wajib diisi.',
            'name.max' => 'Nama fasilitas tidak boleh lebih dari 150 karakter.',
            'description.required' => 'Deskripsi fasilitas wajib diisi.',
            'image.image' => 'Gambar fasilitas harus berupa berkas gambar.',
            'image.mimes' => 'Gambar fasilitas harus berformat JPG, PNG, atau WebP.',
            'image.max' => 'Ukuran gambar fasilitas maksimal 2 MB.',
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'nama fasilitas',
            'description' => 'deskripsi',
            'image' => 'gambar fasilitas',
        ];
    }
}
