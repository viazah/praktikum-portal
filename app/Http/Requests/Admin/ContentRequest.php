<?php

namespace App\Http\Requests\Admin;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Unique;

abstract class ContentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === User::ROLE_ADMIN;
    }

    protected function prepareSlug(string $source): void
    {
        if (! $this->filled('slug') && is_string($this->input($source))) {
            $this->merge(['slug' => Str::slug($this->input($source))]);
        }
    }

    protected function uniqueSlug(string $table, string $routeKey): Unique
    {
        $record = $this->route($routeKey);

        return Rule::unique($table, 'slug')->ignore(is_object($record) ? $record->getKey() : $record);
    }

    /** @return array<int, string> */
    protected function imageRules(): array
    {
        return ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'];
    }
}
