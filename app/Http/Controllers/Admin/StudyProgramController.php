<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\SearchesAdminRecords;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StudyProgramRequest;
use App\Models\StudyProgram;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudyProgramController extends Controller
{
    use SearchesAdminRecords;

    public function index(Request $request): View
    {
        $rows = $this->searchAndPaginate(StudyProgram::query()->orderBy('position')->orderBy('name'), $request, ['name', 'slug', 'degree', 'accreditation']);

        return view('admin.resources.index', [
            'title' => 'Program Studi',
            'description' => 'Kelola nama program, jenjang, akreditasi, dan informasi yang ditampilkan kepada pengunjung.',
            'rows' => $rows,
            'columns' => [
                ['label' => 'Program', 'field' => 'name'],
                ['label' => 'Jenjang', 'field' => 'degree'],
                ['label' => 'Akreditasi', 'field' => 'accreditation'],
                ['label' => 'Status', 'field' => 'is_active', 'format' => 'status'],
            ],
            'searchUrl' => route('admin.study-programs.index'),
            'searchPlaceholder' => 'Cari program studi...',
            'createUrl' => route('admin.study-programs.create'),
            'editRoute' => 'admin.study-programs.edit',
            'editParameters' => fn (StudyProgram $program): array => [$program],
            'deleteRoute' => 'admin.study-programs.destroy',
            'deleteParameters' => fn (StudyProgram $program): array => [$program],
        ]);
    }

    public function create(): View
    {
        return $this->formView(new StudyProgram, 'POST');
    }

    public function store(StudyProgramRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        StudyProgram::query()->create($data);

        return redirect()->route('admin.study-programs.index')->with('status', 'Program studi berhasil ditambahkan.');
    }

    public function edit(StudyProgram $studyProgram): View
    {
        return $this->formView($studyProgram, 'PUT');
    }

    public function update(StudyProgramRequest $request, StudyProgram $studyProgram): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        $studyProgram->update($data);

        return redirect()->route('admin.study-programs.index')->with('status', 'Program studi berhasil diperbarui.');
    }

    public function destroy(StudyProgram $studyProgram): RedirectResponse
    {
        $studyProgram->delete();

        return redirect()->route('admin.study-programs.index')->with('status', 'Program studi berhasil dihapus.');
    }

    private function formView(StudyProgram $program, string $method): View
    {
        return view('admin.resources.form', [
            'title' => 'Program Studi',
            'formTitle' => $program->exists ? 'Sunting Program Studi' : 'Tambah Program Studi',
            'description' => 'Slug akan diisi otomatis dari nama jika dikosongkan.',
            'record' => $program,
            'method' => $method,
            'action' => $program->exists ? route('admin.study-programs.update', $program) : route('admin.study-programs.store'),
            'backUrl' => route('admin.study-programs.index'),
            'fields' => [
                ['name' => 'name', 'label' => 'Nama program studi', 'type' => 'text', 'required' => true, 'wide' => true],
                ['name' => 'slug', 'label' => 'Slug URL', 'type' => 'text', 'required' => true, 'wide' => true],
                ['name' => 'degree', 'label' => 'Jenjang', 'type' => 'text', 'placeholder' => 'Contoh: S1'],
                ['name' => 'accreditation', 'label' => 'Akreditasi', 'type' => 'text'],
                ['name' => 'icon', 'label' => 'Ikon (opsional)', 'type' => 'text', 'placeholder' => 'Nama simbol atau karakter'],
                ['name' => 'position', 'label' => 'Urutan tampil', 'type' => 'number', 'required' => true, 'min' => 0, 'default' => 0],
                ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea', 'rows' => 5, 'wide' => true],
                ['name' => 'is_active', 'label' => 'Status', 'type' => 'checkbox', 'default' => true, 'checkbox_label' => 'Tampilkan di portal publik'],
            ],
        ]);
    }
}
