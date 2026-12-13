<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\SearchesAdminRecords;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    use SearchesAdminRecords;

    public function index(Request $request): View
    {
        $this->authorize('viewAny', User::class);
        $rows = $this->searchAndPaginate(User::query()->orderBy('name'), $request, ['name', 'email']);

        return view('admin.resources.index', [
            'title' => 'Manajemen Pengguna',
            'description' => 'Kelola akun administrator dan editor portal.',
            'rows' => $rows,
            'columns' => [
                ['label' => 'Nama', 'field' => 'name'],
                ['label' => 'Email', 'field' => 'email'],
                ['label' => 'Peran', 'field' => 'role', 'format' => 'status'],
            ],
            'searchUrl' => route('admin.users.index'),
            'searchPlaceholder' => 'Cari nama atau email...',
            'createUrl' => route('admin.users.create'),
            'editRoute' => 'admin.users.edit',
            'editParameters' => fn (User $user): array => [$user],
            'deleteRoute' => 'admin.users.destroy',
            'deleteParameters' => fn (User $user): array => [$user],
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', User::class);

        return $this->formView(new User, 'POST');
    }

    public function store(UserRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $user = User::query()->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
        ]);
        $user->forceFill(['role' => $data['role']])->save();

        return redirect()->route('admin.users.index')->with('status', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(User $user): View
    {
        $this->authorize('update', $user);

        return $this->formView($user, 'PUT');
    }

    public function update(UserRequest $request, User $user): RedirectResponse
    {
        $data = $request->validated();
        $user->fill([
            'name' => $data['name'],
            'email' => $data['email'],
        ]);
        $user->forceFill(['role' => $data['role']]);

        if (filled($data['password'] ?? null)) {
            $user->password = $data['password'];
        }

        $user->save();

        return redirect()->route('admin.users.index')->with('status', 'Pengguna berhasil diperbarui.');
    }

    public function destroy(User $user): RedirectResponse
    {
        $this->authorize('delete', $user);
        abort_if($user->is(auth()->user()), 403, 'Akun yang sedang digunakan tidak dapat dihapus.');
        $user->delete();

        return redirect()->route('admin.users.index')->with('status', 'Pengguna berhasil dihapus.');
    }

    private function formView(User $user, string $method): View
    {
        return view('admin.resources.form', [
            'title' => 'Pengguna',
            'formTitle' => $user->exists ? 'Sunting Pengguna' : 'Tambah Pengguna',
            'description' => $user->exists ? 'Kosongkan kata sandi jika tidak ingin menggantinya.' : 'Kata sandi minimal 12 karakter.',
            'record' => $user,
            'method' => $method,
            'action' => $user->exists ? route('admin.users.update', $user) : route('admin.users.store'),
            'backUrl' => route('admin.users.index'),
            'fields' => [
                ['name' => 'name', 'label' => 'Nama', 'type' => 'text', 'required' => true],
                ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'required' => true],
                ['name' => 'role', 'label' => 'Peran', 'type' => 'select', 'required' => true, 'default' => User::ROLE_EDITOR, 'options' => [User::ROLE_ADMIN => 'Admin', User::ROLE_EDITOR => 'Editor']],
                ['name' => 'password', 'label' => 'Kata sandi', 'type' => 'password', 'required' => ! $user->exists, 'autocomplete' => 'new-password'],
                ['name' => 'password_confirmation', 'label' => 'Konfirmasi kata sandi', 'type' => 'password', 'required' => ! $user->exists, 'autocomplete' => 'new-password'],
            ],
        ]);
    }
}
