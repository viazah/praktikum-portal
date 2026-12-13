<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\SearchesAdminRecords;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SiteLinkRequest;
use App\Models\SiteLink;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteLinkController extends Controller
{
    use SearchesAdminRecords;

    public function index(Request $request): View
    {
        $rows = $this->searchAndPaginate(SiteLink::query()->orderBy('position')->orderBy('label'), $request, ['label', 'url', 'group']);

        return view('admin.resources.index', [
            'title' => 'Tautan Situs',
            'description' => 'Kelola tautan sistem informasi yang ditampilkan pada footer portal.',
            'rows' => $rows,
            'columns' => [
                ['label' => 'Label', 'field' => 'label'],
                ['label' => 'URL', 'field' => 'url'],
                ['label' => 'Kelompok', 'field' => 'group'],
                ['label' => 'Status', 'field' => 'is_active', 'format' => 'status'],
            ],
            'searchUrl' => route('admin.site-links.index'),
            'searchPlaceholder' => 'Cari label, URL, atau kelompok...',
            'createUrl' => route('admin.site-links.create'),
            'editRoute' => 'admin.site-links.edit',
            'editParameters' => fn (SiteLink $link): array => [$link],
            'deleteRoute' => 'admin.site-links.destroy',
            'deleteParameters' => fn (SiteLink $link): array => [$link],
        ]);
    }

    public function create(): View
    {
        return $this->formView(new SiteLink, 'POST');
    }

    public function store(SiteLinkRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        SiteLink::query()->create($data);

        return redirect()->route('admin.site-links.index')->with('status', 'Tautan berhasil ditambahkan.');
    }

    public function edit(SiteLink $siteLink): View
    {
        return $this->formView($siteLink, 'PUT');
    }

    public function update(SiteLinkRequest $request, SiteLink $siteLink): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        $siteLink->update($data);

        return redirect()->route('admin.site-links.index')->with('status', 'Tautan berhasil diperbarui.');
    }

    public function destroy(SiteLink $siteLink): RedirectResponse
    {
        $siteLink->delete();

        return redirect()->route('admin.site-links.index')->with('status', 'Tautan berhasil dihapus.');
    }

    private function formView(SiteLink $link, string $method): View
    {
        return view('admin.resources.form', [
            'title' => 'Tautan Situs',
            'formTitle' => $link->exists ? 'Sunting Tautan' : 'Tambah Tautan',
            'description' => 'Tautan aktif ditampilkan pada footer situs publik.',
            'record' => $link,
            'method' => $method,
            'action' => $link->exists ? route('admin.site-links.update', $link) : route('admin.site-links.store'),
            'backUrl' => route('admin.site-links.index'),
            'fields' => [
                ['name' => 'label', 'label' => 'Label', 'type' => 'text', 'required' => true],
                ['name' => 'group', 'label' => 'Kelompok tautan', 'type' => 'text', 'placeholder' => 'Contoh: Sistem Informasi'],
                ['name' => 'url', 'label' => 'URL', 'type' => 'url', 'required' => true, 'wide' => true, 'placeholder' => 'https://...'],
                ['name' => 'position', 'label' => 'Urutan tampil', 'type' => 'number', 'required' => true, 'min' => 0, 'default' => 0],
                ['name' => 'is_active', 'label' => 'Status', 'type' => 'checkbox', 'default' => true, 'checkbox_label' => 'Tampilkan di footer'],
            ],
        ]);
    }
}
