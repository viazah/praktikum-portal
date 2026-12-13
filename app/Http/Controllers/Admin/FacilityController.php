<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\SearchesAdminRecords;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FacilityRequest;
use App\Models\Facility;
use App\Services\ContentImageStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FacilityController extends Controller
{
    use SearchesAdminRecords;

    public function __construct(private readonly ContentImageStorage $images) {}

    public function index(Request $request): View
    {
        $rows = $this->searchAndPaginate(Facility::query()->orderBy('position')->orderBy('name'), $request, ['name', 'slug', 'description']);

        return view('admin.resources.index', [
            'title' => 'Fasilitas',
            'description' => 'Kelola informasi dan gambar fasilitas kampus yang tampil di portal.',
            'rows' => $rows,
            'columns' => [
                ['label' => 'Nama fasilitas', 'field' => 'name'],
                ['label' => 'Urutan', 'field' => 'position'],
                ['label' => 'Status', 'field' => 'is_active', 'format' => 'status'],
            ],
            'searchUrl' => route('admin.facilities.index'),
            'searchPlaceholder' => 'Cari nama atau deskripsi fasilitas...',
            'createUrl' => route('admin.facilities.create'),
            'editRoute' => 'admin.facilities.edit',
            'editParameters' => fn (Facility $facility): array => [$facility],
            'deleteRoute' => 'admin.facilities.destroy',
            'deleteParameters' => fn (Facility $facility): array => [$facility],
        ]);
    }

    public function create(): View
    {
        return $this->formView(new Facility, 'POST');
    }

    public function store(FacilityRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $image = $data['image'] ?? null;
        unset($data['image']);
        $data['is_active'] = $request->boolean('is_active');

        if ($image) {
            $data['image_path'] = $this->images->store($image, 'facilities');
        }

        Facility::query()->create($data);

        return redirect()->route('admin.facilities.index')->with('status', 'Fasilitas berhasil ditambahkan.');
    }

    public function edit(Facility $facility): View
    {
        return $this->formView($facility, 'PUT');
    }

    public function update(FacilityRequest $request, Facility $facility): RedirectResponse
    {
        $data = $request->validated();
        $image = $data['image'] ?? null;
        unset($data['image']);
        $data['is_active'] = $request->boolean('is_active');
        $oldImage = $facility->image_path;

        if ($image) {
            $data['image_path'] = $this->images->store($image, 'facilities');
        }

        $facility->update($data);

        if ($image) {
            $this->images->delete($oldImage);
        }

        return redirect()->route('admin.facilities.index')->with('status', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        $image = $facility->image_path;
        $facility->delete();
        $this->images->delete($image);

        return redirect()->route('admin.facilities.index')->with('status', 'Fasilitas berhasil dihapus.');
    }

    private function formView(Facility $facility, string $method): View
    {
        return view('admin.resources.form', [
            'title' => 'Fasilitas',
            'formTitle' => $facility->exists ? 'Sunting Fasilitas' : 'Tambah Fasilitas',
            'description' => 'Slug akan diisi otomatis dari nama jika dikosongkan. Gambar maksimal 2 MB.',
            'record' => $facility,
            'method' => $method,
            'action' => $facility->exists ? route('admin.facilities.update', $facility) : route('admin.facilities.store'),
            'backUrl' => route('admin.facilities.index'),
            'fields' => [
                ['name' => 'name', 'label' => 'Nama fasilitas', 'type' => 'text', 'required' => true, 'wide' => true],
                ['name' => 'slug', 'label' => 'Slug URL', 'type' => 'text', 'required' => true, 'wide' => true],
                ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea', 'rows' => 5, 'wide' => true],
                ['name' => 'image', 'label' => 'Gambar fasilitas', 'type' => 'file', 'preview_field' => 'image_url'],
                ['name' => 'position', 'label' => 'Urutan tampil', 'type' => 'number', 'required' => true, 'min' => 0, 'default' => 0],
                ['name' => 'is_active', 'label' => 'Status', 'type' => 'checkbox', 'default' => true, 'checkbox_label' => 'Tampilkan di portal publik'],
            ],
        ]);
    }
}
