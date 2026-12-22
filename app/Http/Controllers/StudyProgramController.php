<?php

namespace App\Http\Controllers;

use App\Support\PortalDummyData;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class StudyProgramController extends Controller
{
    public function index(Request $request): View
    {
        $all = PortalDummyData::studyPrograms();
        $activeDegree = $request->query('jenjang', '');
        $allowedDegrees = ['D4', 'S1', 'D3'];

        if (! in_array($activeDegree, $allowedDegrees, true)) {
            $activeDegree = '';
        }

        $programs = $activeDegree === ''
            ? $all
            : array_values(array_filter($all, fn (array $item) => $item['degree'] === $activeDegree));

        $degrees = [
            '' => 'Semua Jenjang',
            'D4' => 'Sarjana Terapan (D4)',
            'S1' => 'Sarjana (S1)',
            'D3' => 'Diploma III (D3)',
        ];

        return view('program-studi.index', compact('programs', 'degrees', 'activeDegree'));
    }

    public function show(string $slug): View
    {
        $program = PortalDummyData::findBySlug(PortalDummyData::studyPrograms(), $slug);

        abort_if($program === null, 404);

        $allFacilities = PortalDummyData::facilities();
        $relatedFacilities = array_values(array_filter(
            $allFacilities,
            fn (array $facility) => in_array($facility['slug'], $program['facility_slugs'] ?? [], true)
        ));

        return view('program-studi.show', compact('program', 'relatedFacilities'));
    }
}
