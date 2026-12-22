<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StudyProgramRequest;
use App\Models\StudyProgram;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class StudyProgramController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $degree = trim((string) $request->query('jenjang', ''));
        $degrees = ['D3', 'D4', 'S1'];

        if (! in_array($degree, $degrees, true)) {
            $degree = '';
        }

        $programs = StudyProgram::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('name', 'like', '%'.$search.'%')
                        ->orWhere('slug', 'like', '%'.$search.'%')
                        ->orWhere('degree', 'like', '%'.$search.'%');
                });
            })
            ->when($degree !== '', fn ($query) => $query->where('degree', $degree))
            ->orderBy('id')
            ->paginate(5)
            ->withQueryString();

        return view('admin.study-programs.index', compact('programs', 'search', 'degree', 'degrees'));
    }

    public function create(): View
    {
        $program = null;
        $degrees = ['D3', 'D4', 'S1'];

        return view('admin.study-programs.form', compact('program', 'degrees'));
    }

    public function store(StudyProgramRequest $request): RedirectResponse
    {
        StudyProgram::create($request->validated());

        return redirect()->route('admin.program-studi.index')
            ->with('status', 'Program studi berhasil ditambahkan.');
    }

    public function edit(StudyProgram $studyProgram): View
    {
        $program = $studyProgram;
        $degrees = ['D3', 'D4', 'S1'];

        return view('admin.study-programs.form', compact('program', 'degrees'));
    }

    public function update(StudyProgramRequest $request, StudyProgram $studyProgram): RedirectResponse
    {
        $studyProgram->update($request->validated());

        return redirect()->route('admin.program-studi.index')
            ->with('status', 'Program studi berhasil diperbarui.');
    }

    public function destroy(StudyProgram $studyProgram): RedirectResponse
    {
        $studyProgram->delete();

        return redirect()->route('admin.program-studi.index')
            ->with('status', 'Program studi berhasil dihapus.');
    }
}
