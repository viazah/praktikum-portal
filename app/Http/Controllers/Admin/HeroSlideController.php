<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\SearchesAdminRecords;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\HeroSlideRequest;
use App\Models\HeroSlide;
use App\Services\ContentImageStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HeroSlideController extends Controller
{
    use SearchesAdminRecords;

    public function __construct(private readonly ContentImageStorage $images) {}

    public function index(Request $request): View
    {
        $rows = $this->searchAndPaginate(HeroSlide::query()->orderBy('position')->orderByDesc('id'), $request, ['title', 'subtitle']);

        return view('admin.resources.index', [
            'title' => 'Hero Slider',
            'description' => 'Kelola sorotan utama yang tampil pada bagian atas beranda.',
            'rows' => $rows,
            'columns' => [
                ['label' => 'Judul', 'field' => 'title'],
                ['label' => 'Urutan', 'field' => 'position'],
                ['label' => 'Status', 'field' => 'is_active', 'format' => 'status'],
            ],
            'searchUrl' => route('admin.hero-slides.index'),
            'searchPlaceholder' => 'Cari judul atau deskripsi slide...',
            'createUrl' => route('admin.hero-slides.create'),
            'editRoute' => 'admin.hero-slides.edit',
            'editParameters' => fn (HeroSlide $slide): array => [$slide],
            'deleteRoute' => 'admin.hero-slides.destroy',
            'deleteParameters' => fn (HeroSlide $slide): array => [$slide],
        ]);
    }

    public function create(): View
    {
        return $this->formView(new HeroSlide, 'POST');
    }

    public function store(HeroSlideRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $image = $data['image'] ?? null;
        unset($data['image']);
        $data['is_active'] = $request->boolean('is_active');

        if ($image) {
            $data['image_path'] = $this->images->store($image, 'hero-slides');
        }

        HeroSlide::query()->create($data);

        return redirect()->route('admin.hero-slides.index')->with('status', 'Hero slide berhasil ditambahkan.');
    }

    public function edit(HeroSlide $heroSlide): View
    {
        return $this->formView($heroSlide, 'PUT');
    }

    public function update(HeroSlideRequest $request, HeroSlide $heroSlide): RedirectResponse
    {
        $data = $request->validated();
        $image = $data['image'] ?? null;
        unset($data['image']);
        $data['is_active'] = $request->boolean('is_active');
        $oldImage = $heroSlide->image_path;

        if ($image) {
            $data['image_path'] = $this->images->store($image, 'hero-slides');
        }

        $heroSlide->update($data);

        if ($image) {
            $this->images->delete($oldImage);
        }

        return redirect()->route('admin.hero-slides.index')->with('status', 'Hero slide berhasil diperbarui.');
    }

    public function destroy(HeroSlide $heroSlide): RedirectResponse
    {
        $image = $heroSlide->image_path;
        $heroSlide->delete();
        $this->images->delete($image);

        return redirect()->route('admin.hero-slides.index')->with('status', 'Hero slide berhasil dihapus.');
    }

    private function formView(HeroSlide $slide, string $method): View
    {
        return view('admin.resources.form', [
            'title' => 'Hero Slider',
            'formTitle' => $slide->exists ? 'Sunting Hero Slide' : 'Tambah Hero Slide',
            'description' => 'Atur judul, deskripsi, gambar latar, tautan aksi, dan posisi slide.',
            'record' => $slide,
            'method' => $method,
            'action' => $slide->exists ? route('admin.hero-slides.update', $slide) : route('admin.hero-slides.store'),
            'backUrl' => route('admin.hero-slides.index'),
            'fields' => [
                ['name' => 'title', 'label' => 'Judul', 'type' => 'text', 'required' => true, 'wide' => true],
                ['name' => 'subtitle', 'label' => 'Deskripsi', 'type' => 'textarea', 'rows' => 4, 'wide' => true],
                ['name' => 'image', 'label' => 'Gambar latar', 'type' => 'file', 'preview_field' => 'image_url'],
                ['name' => 'button_label', 'label' => 'Label tombol', 'type' => 'text'],
                ['name' => 'button_url', 'label' => 'URL tombol', 'type' => 'url', 'placeholder' => 'https://...'],
                ['name' => 'position', 'label' => 'Urutan tampil', 'type' => 'number', 'required' => true, 'min' => 0, 'default' => 0],
                ['name' => 'is_active', 'label' => 'Status', 'type' => 'checkbox', 'default' => true, 'checkbox_label' => 'Tampilkan di beranda'],
            ],
        ]);
    }
}
