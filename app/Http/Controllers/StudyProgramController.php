<?php

namespace App\Http\Controllers;

use App\Models\StudyProgram;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class StudyProgramController extends Controller
{
    public function index(Request $request): View
    {
        $activeDegree = (string) $request->query('jenjang', '');
        $labels = [
            'D4' => 'Sarjana Terapan (D4)',
            'S1' => 'Sarjana (S1)',
            'D3' => 'Diploma III (D3)',
        ];
        $degrees = ['' => 'Semua Jenjang'] + StudyProgram::query()
            ->distinct()
            ->orderBy('degree')
            ->pluck('degree')
            ->mapWithKeys(fn (string $degree): array => [$degree => $labels[$degree] ?? $degree])
            ->all();

        if (! array_key_exists($activeDegree, $degrees)) {
            $activeDegree = '';
        }

        $programs = StudyProgram::query()
            ->when($activeDegree !== '', fn ($query) => $query->where('degree', $activeDegree))
            ->orderBy('id')
            ->get();

        return view('program-studi.index', compact('programs', 'degrees', 'activeDegree'));
    }

    public function show(string $slug): View
    {
        $program = StudyProgram::where('slug', $slug)->firstOrFail();

        return view('program-studi.show', compact('program'));
    }
}
