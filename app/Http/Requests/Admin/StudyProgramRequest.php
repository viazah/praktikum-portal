<?php

namespace App\Http\Requests\Admin;

class StudyProgramRequest extends ContentRequest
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
            'slug' => ['required', 'string', 'alpha_dash', 'max:255', $this->uniqueSlug('study_programs', 'study_program')],
            'degree' => ['nullable', 'string', 'max:50'],
            'accreditation' => ['nullable', 'string', 'max:100'],
            'icon' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'is_active' => ['sometimes', 'boolean'],
            'position' => ['required', 'integer', 'min:0'],
        ];
    }
}
