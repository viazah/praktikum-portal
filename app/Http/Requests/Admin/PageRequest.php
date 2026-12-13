<?php

namespace App\Http\Requests\Admin;

use App\Models\Page;
use Illuminate\Validation\Rule;

class PageRequest extends ContentRequest
{
    protected function prepareForValidation(): void
    {
        $this->prepareSlug('title');
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        return [
            'type' => [
                'required',
                Rule::in([Page::TYPE_WELCOME, Page::TYPE_VISION, Page::TYPE_MISSION]),
                Rule::unique('pages', 'type')->ignore($this->route('page')?->id),
            ],
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'alpha_dash', 'max:255', $this->uniqueSlug('pages', 'page')],
            'content' => ['required', 'string'],
            'image' => $this->imageRules(),
            'status' => ['required', Rule::in([Page::STATUS_DRAFT, Page::STATUS_PUBLISHED])],
        ];
    }
}
