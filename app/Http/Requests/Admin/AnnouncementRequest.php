<?php

namespace App\Http\Requests\Admin;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;

class AnnouncementRequest extends FormRequest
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
            'published_at' => ['nullable', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul pengumuman wajib diisi.',
            'title.max' => 'Judul pengumuman tidak boleh lebih dari 150 karakter.',
            'content.required' => 'Isi pengumuman wajib diisi.',
            'published_at.date' => 'Tanggal terbit tidak valid.',
        ];
    }

    public function attributes(): array
    {
        return [
            'title' => 'judul pengumuman',
            'content' => 'isi pengumuman',
            'published_at' => 'tanggal terbit',
        ];
    }
}
