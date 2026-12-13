@extends('layouts.admin')

@section('title', $title)

@section('content')
    <header class="mb-7 flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.16em] text-primary">Pengelolaan Konten</p>
            <h1 class="mt-2 font-display text-3xl font-bold">{{ $title }}</h1>
            <p class="mt-2 max-w-2xl text-sm text-on-surface-variant">{{ $description }}</p>
        </div>
        <a href="{{ $createUrl }}" class="inline-flex items-center gap-2 rounded bg-primary px-4 py-3 text-sm font-bold text-white transition hover:bg-primary-container">＋ Tambah {{ $title }}</a>
    </header>

    @if (session('status'))
        <div role="status" class="mb-5 rounded border border-green-300 bg-green-50 px-4 py-3 text-sm text-green-900">{{ session('status') }}</div>
    @endif

    <form method="GET" action="{{ $searchUrl }}" class="mb-5 flex flex-col gap-3 rounded-md border border-outline-variant bg-surface p-4 sm:flex-row">
        @if (isset($searchParameters))
            @foreach ($searchParameters as $key => $value)
                <input type="hidden" name="{{ $key }}" value="{{ $value }}">
            @endforeach
        @endif
        <label for="admin-search" class="sr-only">{{ $searchPlaceholder }}</label>
        <input id="admin-search" type="search" name="q" value="{{ request('q') }}" placeholder="{{ $searchPlaceholder }}" class="min-w-0 flex-1 rounded border border-outline-variant px-4 py-2.5 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
        <button type="submit" class="rounded bg-primary px-5 py-2.5 text-sm font-bold text-white hover:bg-primary-container">Cari</button>
        @if (request()->filled('q'))
            <a href="{{ $searchUrl }}" class="rounded border border-outline-variant px-4 py-2.5 text-center text-sm font-bold text-primary hover:bg-surface-low">Reset</a>
        @endif
    </form>

    <div class="overflow-hidden rounded-md border border-outline-variant bg-surface">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[42rem] border-collapse text-left">
                <thead class="border-b border-outline-variant bg-surface-low text-xs uppercase tracking-wide text-on-surface-variant">
                    <tr>
                        @foreach ($columns as $column)
                            <th scope="col" class="px-4 py-3 font-bold">{{ $column['label'] }}</th>
                        @endforeach
                        <th scope="col" class="px-4 py-3 text-right font-bold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($rows as $row)
                        <tr class="hover:bg-surface-low">
                            @foreach ($columns as $column)
                                @php($value = data_get($row, $column['field']))
                                <td class="max-w-sm px-4 py-3.5 text-sm {{ $loop->first ? 'font-semibold text-on-surface' : 'text-on-surface-variant' }}">
                                    @if (($column['format'] ?? null) === 'status')
                                        <span @class(['inline-flex rounded-full px-2.5 py-1 text-xs font-bold', 'bg-green-100 text-green-900' => $value === 'published' || $value === true || $value === 'admin', 'bg-amber-100 text-amber-900' => $value === 'draft' || $value === false || $value === 'editor'])>{{ is_bool($value) ? ($value ? 'Aktif' : 'Nonaktif') : ucfirst((string) $value) }}</span>
                                    @elseif ($value instanceof \DateTimeInterface)
                                        {{ $value->format('d M Y') }}
                                    @else
                                        {{ $value ?? '—' }}
                                    @endif
                                </td>
                            @endforeach
                            <td class="whitespace-nowrap px-4 py-3.5 text-right text-sm">
                                <a href="{{ route($editRoute, $editParameters($row)) }}" class="mr-3 font-bold text-primary hover:underline">Ubah</a>
                                <form method="POST" action="{{ route($deleteRoute, $deleteParameters($row)) }}" class="inline" onsubmit="return confirm('Hapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="font-bold text-red-700 hover:underline">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="{{ count($columns) + 1 }}" class="px-5 py-12 text-center text-sm text-on-surface-variant">{{ $emptyMessage ?? 'Belum ada data.' }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-outline-variant bg-surface-low px-4 py-3">{{ $rows->links() }}</div>
    </div>
@endsection
