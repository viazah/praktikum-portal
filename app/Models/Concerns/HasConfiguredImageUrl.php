<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Facades\Storage;

trait HasConfiguredImageUrl
{
    protected function imagePathAttribute(): string
    {
        return 'image_path';
    }

    protected function imageUrl(): Attribute
    {
        return Attribute::get(function (): ?string {
            $path = $this->getAttribute($this->imagePathAttribute());

            return $path ? Storage::disk(config('filesystems.content_disk'))->url($path) : null;
        });
    }
}
