<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\SearchesAdminRecords;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PostRequest;
use App\Models\Post;
use App\Services\ContentImageStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PostController extends Controller
{
    use SearchesAdminRecords;

    public function __construct(private readonly ContentImageStorage $images) {}

    public function index(Request $request, string $type): View
    {
        $type = $this->resolveType($type);
        $this->authorize('viewAny', Post::class);

        $rows = $this->searchAndPaginate(
            Post::query()->with('user')->where('type', $type)->latest(),
            $request,
            ['title', 'category', 'summary', 'content'],
        );
        $parameters = ['type' => $type];

        return view('admin.resources.index', [
            'title' => $type === Post::TYPE_NEWS ? 'Berita' : 'Pengumuman',
            'description' => 'Tambah, cari, sunting, dan atur status publikasi '.$this->typeLabel($type).'.',
            'rows' => $rows,
            'columns' => [
                ['label' => 'Judul', 'field' => 'title'],
                ['label' => 'Kategori', 'field' => 'category'],
                ['label' => 'Status', 'field' => 'status', 'format' => 'status'],
                ['label' => 'Tanggal terbit', 'field' => 'published_at'],
            ],
            'searchUrl' => route('admin.posts.index', $parameters),
            'searchParameters' => $parameters,
            'searchPlaceholder' => 'Cari judul, ringkasan, atau isi...',
            'createUrl' => route('admin.posts.create', $parameters),
            'editRoute' => 'admin.posts.edit',
            'editParameters' => fn (Post $post): array => ['type' => $type, 'post' => $post],
            'deleteRoute' => 'admin.posts.destroy',
            'deleteParameters' => fn (Post $post): array => ['type' => $type, 'post' => $post],
            'emptyMessage' => 'Belum ada '.$this->typeLabel($type).'.',
        ]);
    }

    public function create(Request $request, string $type): View
    {
        $type = $this->resolveType($type);
        $this->authorize('create', Post::class);

        return $this->formView($type, new Post, 'POST');
    }

    public function store(PostRequest $request, string $type): RedirectResponse
    {
        $type = $this->resolveType($type);
        $data = $request->validated();
        $image = $data['image'] ?? null;
        unset($data['image']);

        if ($image) {
            $data['image_path'] = $this->images->store($image, 'posts');
        }

        $data['type'] = $type;
        $data['user_id'] = $request->user()->getKey();
        $data['published_at'] = $this->publicationTime($data['status'], $data['published_at'] ?? null);
        Post::query()->create($data);

        return redirect()->route('admin.posts.index', ['type' => $type])->with('status', 'Konten berhasil ditambahkan.');
    }

    public function edit(Request $request, string $type, Post $post): View
    {
        $type = $this->resolveType($type);
        abort_unless($post->type === $type, 404);
        $this->authorize('update', $post);

        return $this->formView($type, $post, 'PUT');
    }

    public function update(PostRequest $request, string $type, Post $post): RedirectResponse
    {
        $type = $this->resolveType($type);
        abort_unless($post->type === $type, 404);
        $data = $request->validated();
        $image = $data['image'] ?? null;
        unset($data['image']);
        $oldImage = $post->image_path;

        if ($image) {
            $data['image_path'] = $this->images->store($image, 'posts');
        }

        $data['published_at'] = $this->publicationTime($data['status'], $data['published_at'] ?? null, $post);
        $post->update($data);

        if ($image) {
            $this->images->delete($oldImage);
        }

        return redirect()->route('admin.posts.index', ['type' => $type])->with('status', 'Konten berhasil diperbarui.');
    }

    public function destroy(Request $request, string $type, Post $post): RedirectResponse
    {
        $type = $this->resolveType($type);
        abort_unless($post->type === $type, 404);
        $this->authorize('delete', $post);
        $image = $post->image_path;
        $post->delete();
        $this->images->delete($image);

        return redirect()->route('admin.posts.index', ['type' => $type])->with('status', 'Konten berhasil dihapus.');
    }

    private function formView(string $type, Post $post, string $method): View
    {
        $parameters = ['type' => $type];
        $fields = [
            ['name' => 'title', 'label' => 'Judul', 'type' => 'text', 'required' => true, 'wide' => true],
            ['name' => 'slug', 'label' => 'Slug URL', 'type' => 'text', 'required' => true, 'wide' => true],
            ['name' => 'category', 'label' => 'Kategori', 'type' => 'text', 'placeholder' => 'Contoh: Akademik'],
            ['name' => 'status', 'label' => 'Status publikasi', 'type' => 'select', 'required' => true, 'default' => Post::STATUS_DRAFT, 'options' => [Post::STATUS_DRAFT => 'Draf', Post::STATUS_PUBLISHED => 'Terbit']],
            ['name' => 'summary', 'label' => 'Ringkasan', 'type' => 'textarea', 'rows' => 3, 'wide' => true],
            ['name' => 'content', 'label' => 'Isi lengkap', 'type' => 'textarea', 'rows' => 10, 'required' => true, 'wide' => true],
            ['name' => 'image', 'label' => 'Gambar sampul', 'type' => 'file', 'preview_field' => 'image_url'],
            ['name' => 'published_at', 'label' => 'Waktu terbit (opsional)', 'type' => 'datetime-local'],
        ];

        return view('admin.resources.form', [
            'title' => $this->typeLabel($type),
            'formTitle' => $post->exists ? 'Sunting '.$this->typeLabel($type) : 'Tambah '.$this->typeLabel($type),
            'description' => 'Slug dibuat dari judul jika dikosongkan. Gambar maksimal 2 MB.',
            'record' => $post,
            'fields' => $fields,
            'method' => $method,
            'action' => $post->exists
                ? route('admin.posts.update', ['type' => $type, 'post' => $post])
                : route('admin.posts.store', $parameters),
            'backUrl' => route('admin.posts.index', $parameters),
            'submitLabel' => 'Simpan '.$this->typeLabel($type),
        ]);
    }

    private function resolveType(string $type): string
    {
        abort_unless(in_array($type, [Post::TYPE_NEWS, Post::TYPE_ANNOUNCEMENT], true), 404);

        return $type;
    }

    private function typeLabel(string $type): string
    {
        return $type === Post::TYPE_NEWS ? 'berita' : 'pengumuman';
    }

    private function publicationTime(string $status, mixed $time, ?Post $post = null): mixed
    {
        if ($status !== Post::STATUS_PUBLISHED) {
            return null;
        }

        return $time ?? $post?->published_at ?? now();
    }
}
