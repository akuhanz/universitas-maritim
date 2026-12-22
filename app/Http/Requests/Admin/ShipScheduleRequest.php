<?php

namespace App\Http\Requests\Admin;

use App\Models\ShipSchedule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ShipScheduleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    public function rules(): array
    {
        $courseRule = Rule::exists('maritime_courses', 'id');

        if ((int) $this->input('maritime_course_id') !== (int) ($this->route('ship_schedule')?->maritime_course_id ?? 0)) {
            $courseRule->where('is_published', true);
        }

        return [
            'maritime_course_id' => ['required', 'integer', $courseRule],
            'ship_name' => ['required', 'string', 'max:150'],
            'departure_port' => ['required', 'string', 'max:150'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'status' => ['required', Rule::in(array_keys(ShipSchedule::STATUSES))],
        ];
    }

    public function messages(): array
    {
        return [
            'maritime_course_id.required' => 'Pelatihan wajib dipilih.',
            'maritime_course_id.exists' => 'Pelatihan harus dipilih dari pelatihan yang dipublikasikan.',
            'ship_name.required' => 'Nama kapal wajib diisi.',
            'ship_name.max' => 'Nama kapal tidak boleh lebih dari 150 karakter.',
            'departure_port.required' => 'Pelabuhan keberangkatan wajib diisi.',
            'departure_port.max' => 'Pelabuhan keberangkatan tidak boleh lebih dari 150 karakter.',
            'start_date.required' => 'Tanggal mulai wajib diisi.',
            'start_date.date' => 'Tanggal mulai tidak valid.',
            'end_date.required' => 'Tanggal selesai wajib diisi.',
            'end_date.date' => 'Tanggal selesai tidak valid.',
            'end_date.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
            'status.required' => 'Status jadwal wajib dipilih.',
            'status.in' => 'Status jadwal tidak valid.',
        ];
    }

    public function attributes(): array
    {
        return [
            'maritime_course_id' => 'pelatihan',
            'ship_name' => 'nama kapal',
            'departure_port' => 'pelabuhan keberangkatan',
            'start_date' => 'tanggal mulai',
            'end_date' => 'tanggal selesai',
            'status' => 'status jadwal',
        ];
    }
}
