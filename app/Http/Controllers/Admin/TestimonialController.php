<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\SearchesAdminRecords;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TestimonialRequest;
use App\Models\Testimonial;
use App\Services\ContentImageStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TestimonialController extends Controller
{
    use SearchesAdminRecords;

    public function __construct(private readonly ContentImageStorage $images) {}

    public function index(Request $request): View
    {
        $rows = $this->searchAndPaginate(Testimonial::query()->orderBy('position')->orderBy('name'), $request, ['name', 'role', 'quote']);

        return view('admin.resources.index', [
            'title' => 'Testimoni',
            'description' => 'Kelola kutipan, identitas, dan foto testimoni yang ditampilkan pada beranda.',
            'rows' => $rows,
            'columns' => [
                ['label' => 'Nama', 'field' => 'name'],
                ['label' => 'Peran', 'field' => 'role'],
                ['label' => 'Status', 'field' => 'is_active', 'format' => 'status'],
            ],
            'searchUrl' => route('admin.testimonials.index'),
            'searchPlaceholder' => 'Cari nama atau kutipan...',
            'createUrl' => route('admin.testimonials.create'),
            'editRoute' => 'admin.testimonials.edit',
            'editParameters' => fn (Testimonial $testimonial): array => [$testimonial],
            'deleteRoute' => 'admin.testimonials.destroy',
            'deleteParameters' => fn (Testimonial $testimonial): array => [$testimonial],
        ]);
    }

    public function create(): View
    {
        return $this->formView(new Testimonial, 'POST');
    }

    public function store(TestimonialRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $image = $data['image'] ?? null;
        unset($data['image']);
        $data['is_active'] = $request->boolean('is_active');

        if ($image) {
            $data['avatar_path'] = $this->images->store($image, 'testimonials');
        }

        Testimonial::query()->create($data);

        return redirect()->route('admin.testimonials.index')->with('status', 'Testimoni berhasil ditambahkan.');
    }

    public function edit(Testimonial $testimonial): View
    {
        return $this->formView($testimonial, 'PUT');
    }

    public function update(TestimonialRequest $request, Testimonial $testimonial): RedirectResponse
    {
        $data = $request->validated();
        $image = $data['image'] ?? null;
        unset($data['image']);
        $data['is_active'] = $request->boolean('is_active');
        $oldImage = $testimonial->avatar_path;

        if ($image) {
            $data['avatar_path'] = $this->images->store($image, 'testimonials');
        }

        $testimonial->update($data);

        if ($image) {
            $this->images->delete($oldImage);
        }

        return redirect()->route('admin.testimonials.index')->with('status', 'Testimoni berhasil diperbarui.');
    }

    public function destroy(Testimonial $testimonial): RedirectResponse
    {
        $image = $testimonial->avatar_path;
        $testimonial->delete();
        $this->images->delete($image);

        return redirect()->route('admin.testimonials.index')->with('status', 'Testimoni berhasil dihapus.');
    }

    private function formView(Testimonial $testimonial, string $method): View
    {
        return view('admin.resources.form', [
            'title' => 'Testimoni',
            'formTitle' => $testimonial->exists ? 'Sunting Testimoni' : 'Tambah Testimoni',
            'description' => 'Isi kutipan dan identitas sumber testimoni.',
            'record' => $testimonial,
            'method' => $method,
            'action' => $testimonial->exists ? route('admin.testimonials.update', $testimonial) : route('admin.testimonials.store'),
            'backUrl' => route('admin.testimonials.index'),
            'fields' => [
                ['name' => 'name', 'label' => 'Nama', 'type' => 'text', 'required' => true],
                ['name' => 'role', 'label' => 'Identitas / peran', 'type' => 'text'],
                ['name' => 'quote', 'label' => 'Kutipan', 'type' => 'textarea', 'rows' => 6, 'required' => true, 'wide' => true],
                ['name' => 'image', 'label' => 'Foto / avatar', 'type' => 'file', 'preview_field' => 'image_url'],
                ['name' => 'position', 'label' => 'Urutan tampil', 'type' => 'number', 'required' => true, 'min' => 0, 'default' => 0],
                ['name' => 'is_active', 'label' => 'Status', 'type' => 'checkbox', 'default' => true, 'checkbox_label' => 'Tampilkan di beranda'],
            ],
        ]);
    }
}
