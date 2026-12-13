<?php

namespace App\Http\Requests\Admin;

class FacilityRequest extends ContentRequest
{
    protected function prepareForValidation(): void
    {
        $this->prepareSlug('name');
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'alpha_dash', 'max:255', $this->uniqueSlug('facilities', 'facility')],
            'description' => ['nullable', 'string'],
            'image' => $this->imageRules(),
            'is_active' => ['sometimes', 'boolean'],
            'position' => ['required', 'integer', 'min:0'],
        ];
    }
}
