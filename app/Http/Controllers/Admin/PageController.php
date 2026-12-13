<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\SearchesAdminRecords;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PageRequest;
use App\Models\Page;
use App\Services\ContentImageStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    use SearchesAdminRecords;

    public function __construct(private readonly ContentImageStorage $images) {}

    public function index(Request $request): View
    {
        $rows = $this->searchAndPaginate(Page::query()->latest(), $request, ['title', 'slug', 'content', 'type']);

        return view('admin.resources.index', [
            'title' => 'Sambutan & Profil',
            'description' => 'Kelola sambutan pimpinan serta konten visi dan misi yang tampil di halaman publik.',
            'rows' => $rows,
            'columns' => [
                ['label' => 'Judul', 'field' => 'title'],
                ['label' => 'Bagian', 'field' => 'type'],
                ['label' => 'Status', 'field' => 'status', 'format' => 'status'],
            ],
            'searchUrl' => route('admin.pages.index'),
            'searchPlaceholder' => 'Cari judul atau isi halaman...',
            'createUrl' => route('admin.pages.create'),
            'editRoute' => 'admin.pages.edit',
            'editParameters' => fn (Page $page): array => [$page],
            'deleteRoute' => 'admin.pages.destroy',
            'deleteParameters' => fn (Page $page): array => [$page],
            'emptyMessage' => 'Belum ada halaman sambutan atau profil.',
        ]);
    }

    public function create(): View
    {
        return $this->formView(new Page, 'POST');
    }

    public function store(PageRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $image = $data['image'] ?? null;
        unset($data['image']);

        if ($image) {
            $data['image_path'] = $this->images->store($image, 'pages');
        }

        Page::query()->create($data);

        return redirect()->route('admin.pages.index')->with('status', 'Halaman berhasil ditambahkan.');
    }

    public function edit(Page $page): View
    {
        return $this->formView($page, 'PUT');
    }

    public function update(PageRequest $request, Page $page): RedirectResponse
    {
        $data = $request->validated();
        $image = $data['image'] ?? null;
        unset($data['image']);
        $oldImage = $page->image_path;

        if ($image) {
            $data['image_path'] = $this->images->store($image, 'pages');
        }

        $page->update($data);

        if ($image) {
            $this->images->delete($oldImage);
        }

        return redirect()->route('admin.pages.index')->with('status', 'Halaman berhasil diperbarui.');
    }

    public function destroy(Page $page): RedirectResponse
    {
        $image = $page->image_path;
        $page->delete();
        $this->images->delete($image);

        return redirect()->route('admin.pages.index')->with('status', 'Halaman berhasil dihapus.');
    }

    private function formView(Page $page, string $method): View
    {
        $fields = [
            ['name' => 'type', 'label' => 'Bagian halaman', 'type' => 'select', 'required' => true, 'options' => [Page::TYPE_WELCOME => 'Sambutan pimpinan', Page::TYPE_VISION => 'Visi', Page::TYPE_MISSION => 'Misi']],
            ['name' => 'title', 'label' => 'Judul', 'type' => 'text', 'required' => true, 'wide' => true],
            ['name' => 'slug', 'label' => 'Slug URL', 'type' => 'text', 'required' => true, 'wide' => true],
            ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'required' => true, 'default' => Page::STATUS_DRAFT, 'options' => [Page::STATUS_DRAFT => 'Draf', Page::STATUS_PUBLISHED => 'Terbit']],
            ['name' => 'content', 'label' => 'Isi', 'type' => 'textarea', 'rows' => 9, 'required' => true, 'wide' => true, 'placeholder' => 'Untuk bagian Misi, tulis satu butir pada setiap baris.'],
            ['name' => 'image', 'label' => 'Foto pimpinan (khusus sambutan)', 'type' => 'file', 'preview_field' => 'image_url'],
        ];

        return view('admin.resources.form', [
            'title' => 'Sambutan & Profil',
            'formTitle' => $page->exists ? 'Sunting Halaman' : 'Tambah Halaman',
            'description' => 'Sambutan, visi, dan misi dikelola sebagai bagian halaman terpisah.',
            'record' => $page,
            'fields' => $fields,
            'method' => $method,
            'action' => $page->exists ? route('admin.pages.update', $page) : route('admin.pages.store'),
            'backUrl' => route('admin.pages.index'),
        ]);
    }
}
