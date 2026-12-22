<?php

namespace App\Http\Requests\Admin;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;

class NewsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return in_array($this->user()?->role, [User::ROLE_ADMIN, User::ROLE_EDITOR], true);
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'content' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'published_at' => ['nullable', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul berita wajib diisi.',
            'title.max' => 'Judul berita tidak boleh lebih dari 150 karakter.',
            'content.required' => 'Isi berita wajib diisi.',
            'image.image' => 'Gambar sampul harus berupa berkas gambar.',
            'image.mimes' => 'Gambar sampul harus berformat JPG, PNG, atau WebP.',
            'image.max' => 'Ukuran gambar sampul maksimal 2 MB.',
            'published_at.date' => 'Tanggal terbit tidak valid.',
        ];
    }

    public function attributes(): array
    {
        return [
            'title' => 'judul berita',
            'content' => 'isi berita',
            'image' => 'gambar sampul',
            'published_at' => 'tanggal terbit',
        ];
    }
}
