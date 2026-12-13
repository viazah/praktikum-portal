<?php

namespace App\Http\Requests\Admin;

class SiteLinkRequest extends ContentRequest
{
    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        return [
            'label' => ['required', 'string', 'max:255'],
            'url' => ['required', 'url', 'max:2048'],
            'group' => ['nullable', 'string', 'max:100'],
            'is_active' => ['sometimes', 'boolean'],
            'position' => ['required', 'integer', 'min:0'],
        ];
    }
}
