<?php

namespace App\Models;

use App\Models\Concerns\HasConfiguredImageUrl;
use Database\Factories\HeroSlideFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['title', 'subtitle', 'image_path', 'button_label', 'button_url', 'is_active', 'position'])]
class HeroSlide extends Model
{
    use HasConfiguredImageUrl;

    /** @use HasFactory<HeroSlideFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'position' => 'integer',
        ];
    }
}
