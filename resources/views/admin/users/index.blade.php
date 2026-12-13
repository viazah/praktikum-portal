@extends('layouts.admin')

@section('title', 'Manajemen Pengguna')

@section('content')
    <header class="mb-8">
        <p class="text-sm font-bold uppercase tracking-wide text-primary">Pengaturan</p>
        <h1 class="mt-2 font-display text-3xl font-bold">Manajemen Pengguna</h1>
        <p class="mt-2 text-on-surface-variant">Daftar akun admin dan editor yang memiliki akses ke portal.</p>
    </header>

    <div class="overflow-x-auto rounded-md border border-outline-variant bg-surface">
        <table class="w-full min-w-[36rem] text-left">
            <thead class="bg-surface-low text-sm text-on-surface-variant">
                <tr>
                    <th scope="col" class="px-5 py-3">Nama</th>
                    <th scope="col" class="px-5 py-3">Email</th>
                    <th scope="col" class="px-5 py-3">Peran</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @forelse ($users as $user)
                    <tr>
                        <td class="px-5 py-4 font-semibold">{{ $user->name }}</td>
                        <td class="px-5 py-4">{{ $user->email }}</td>
                        <td class="px-5 py-4">{{ ucfirst($user->role) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="px-5 py-8 text-center text-on-surface-variant">Belum ada pengguna.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-5">{{ $users->links() }}</div>
@endsection
