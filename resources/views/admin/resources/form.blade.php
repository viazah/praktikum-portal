@extends('layouts.admin')

@section('title', $formTitle)

@section('content')
    <header class="mb-7">
        <a href="{{ $backUrl }}" class="text-sm font-bold text-primary hover:underline">← Kembali ke {{ $title }}</a>
        <p class="mt-5 text-xs font-bold uppercase tracking-[0.16em] text-primary">Pengelolaan Konten</p>
        <h1 class="mt-2 font-display text-3xl font-bold">{{ $formTitle }}</h1>
        <p class="mt-2 text-sm text-on-surface-variant">{{ $description }}</p>
    </header>

    <form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="max-w-4xl overflow-hidden rounded-md border border-outline-variant bg-surface">
        @csrf
        @if ($method !== 'POST')
            @method($method)
        @endif
        <div class="grid gap-5 p-5 sm:grid-cols-2 sm:p-7">
            @foreach ($fields as $field)
                @php
                    $fieldName = $field['name'];
                    $storedValue = $field['type'] === 'password' ? ($field['default'] ?? '') : data_get($record, $field['value_field'] ?? $fieldName, $field['default'] ?? '');
                    $storedValue = $storedValue ?? ($field['default'] ?? '');
                    $fieldValue = old($fieldName, $storedValue);
                    if ($field['type'] === 'datetime-local' && $fieldValue instanceof \DateTimeInterface) {
                        $fieldValue = $fieldValue->format('Y-m-d\TH:i');
                    }
                    $wide = ($field['wide'] ?? false) || in_array($field['type'], ['textarea', 'file'], true);
                @endphp
                <div @class(['sm:col-span-2' => $wide])>
                    @if ($field['type'] === 'hidden')
                        <input type="hidden" name="{{ $fieldName }}" value="{{ $fieldValue }}">
                    @else
                        <label for="field-{{ $fieldName }}" class="mb-1.5 block text-sm font-bold text-on-surface">{{ $field['label'] }} @if ($field['required'] ?? false)<span class="text-red-700">*</span>@endif</label>
                        @if ($field['type'] === 'textarea')
                            <textarea id="field-{{ $fieldName }}" name="{{ $fieldName }}" rows="{{ $field['rows'] ?? 5 }}" @required($field['required'] ?? false) placeholder="{{ $field['placeholder'] ?? '' }}" class="w-full rounded border border-outline-variant px-3 py-2.5 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">{{ $fieldValue }}</textarea>
                        @elseif ($field['type'] === 'select')
                            <select id="field-{{ $fieldName }}" name="{{ $fieldName }}" @required($field['required'] ?? false) class="w-full rounded border border-outline-variant bg-white px-3 py-2.5 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
                                @foreach ($field['options'] as $optionValue => $optionLabel)
                                    <option value="{{ $optionValue }}" @selected((string) $fieldValue === (string) $optionValue)>{{ $optionLabel }}</option>
                                @endforeach
                            </select>
                        @elseif ($field['type'] === 'checkbox')
                            <input type="hidden" name="{{ $fieldName }}" value="0">
                            <label class="flex items-center gap-2 rounded border border-outline-variant px-3 py-2.5 text-sm">
                                <input id="field-{{ $fieldName }}" type="checkbox" name="{{ $fieldName }}" value="1" @checked((bool) $fieldValue) class="rounded border-outline-variant text-primary focus:ring-primary">
                                {{ $field['checkbox_label'] ?? 'Aktif' }}
                            </label>
                        @elseif ($field['type'] === 'file')
                            <input id="field-{{ $fieldName }}" type="file" name="{{ $fieldName }}" accept="image/jpeg,image/png,image/webp" class="w-full rounded border border-dashed border-outline px-3 py-3 text-sm" @required(($field['required'] ?? false) && ! data_get($record, $field['preview_field'] ?? 'image_url'))>
                            <p class="mt-1 text-xs text-on-surface-variant">JPG, PNG, atau WebP, maksimal 2 MB. Gambar lama dipertahankan jika tidak memilih file baru.</p>
                            @if (data_get($record, $field['preview_field'] ?? 'image_url'))
                                <img src="{{ data_get($record, $field['preview_field'] ?? 'image_url') }}" alt="Pratinjau gambar saat ini" class="mt-3 h-28 rounded border border-outline-variant object-cover">
                            @endif
                        @else
                            <input id="field-{{ $fieldName }}" type="{{ $field['type'] }}" name="{{ $fieldName }}" value="{{ $fieldValue }}" @required($field['required'] ?? false) @if (isset($field['min'])) min="{{ $field['min'] }}" @endif @if (isset($field['placeholder'])) placeholder="{{ $field['placeholder'] }}" @endif @if (isset($field['autocomplete'])) autocomplete="{{ $field['autocomplete'] }}" @endif class="w-full rounded border border-outline-variant px-3 py-2.5 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
                        @endif
                        @error($fieldName)
                            <p class="mt-1 text-sm text-red-700" role="alert">{{ $message }}</p>
                        @enderror
                    @endif
                </div>
            @endforeach
        </div>
        @if ($errors->any())
            <div class="mx-5 mb-5 rounded border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-900 sm:mx-7">Periksa kembali data yang ditandai sebelum menyimpan.</div>
        @endif
        <footer class="flex flex-wrap justify-end gap-3 border-t border-outline-variant bg-surface-low px-5 py-4 sm:px-7">
            <a href="{{ $backUrl }}" class="rounded border border-outline-variant bg-white px-4 py-2.5 text-sm font-bold text-primary">Batal</a>
            <button type="submit" class="rounded bg-primary px-5 py-2.5 text-sm font-bold text-white hover:bg-primary-container">{{ $submitLabel ?? 'Simpan' }}</button>
        </footer>
    </form>
@endsection
