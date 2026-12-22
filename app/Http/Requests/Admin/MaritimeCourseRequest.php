<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class MaritimeCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'category' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string'],
            'requirements' => ['required', 'string'],
            'duration_days' => ['required', 'integer', 'min:1', 'max:65535'],
            'quota' => ['required', 'integer', 'min:1', 'max:65535'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_published' => ['required', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Nama pelatihan wajib diisi.',
            'title.max' => 'Nama pelatihan tidak boleh lebih dari 150 karakter.',
            'category.required' => 'Kategori wajib diisi.',
            'category.max' => 'Kategori tidak boleh lebih dari 100 karakter.',
            'description.required' => 'Deskripsi pelatihan wajib diisi.',
            'requirements.required' => 'Persyaratan peserta wajib diisi.',
            'duration_days.required' => 'Durasi pelatihan wajib diisi.',
            'duration_days.integer' => 'Durasi pelatihan harus berupa bilangan bulat.',
            'duration_days.min' => 'Durasi pelatihan minimal 1 hari.',
            'quota.required' => 'Kuota peserta wajib diisi.',
            'quota.integer' => 'Kuota peserta harus berupa bilangan bulat.',
            'quota.min' => 'Kuota peserta minimal 1 orang.',
            'image.image' => 'Gambar sampul harus berupa berkas gambar.',
            'image.mimes' => 'Gambar sampul harus berformat JPG, PNG, atau WebP.',
            'image.max' => 'Ukuran gambar sampul maksimal 2 MB.',
            'is_published.required' => 'Status pendaftaran wajib dipilih.',
            'is_published.boolean' => 'Status pendaftaran tidak valid.',
        ];
    }

    public function attributes(): array
    {
        return [
            'title' => 'nama pelatihan',
            'category' => 'kategori',
            'description' => 'deskripsi pelatihan',
            'requirements' => 'persyaratan peserta',
            'duration_days' => 'durasi pelatihan',
            'quota' => 'kuota peserta',
            'image' => 'gambar sampul',
            'is_published' => 'status pendaftaran',
        ];
    }
}
