<?php

namespace App\Http\Requests\Admin;

class TestimonialRequest extends ContentRequest
{
    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'role' => ['nullable', 'string', 'max:255'],
            'quote' => ['required', 'string'],
            'image' => $this->imageRules(),
            'is_active' => ['sometimes', 'boolean'],
            'position' => ['required', 'integer', 'min:0'],
        ];
    }
}
