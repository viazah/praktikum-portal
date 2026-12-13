<?php

namespace App\Models;

use App\Models\Concerns\HasConfiguredImageUrl;
use Database\Factories\TestimonialFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'role', 'quote', 'avatar_path', 'is_active', 'position'])]
class Testimonial extends Model
{
    use HasConfiguredImageUrl;

    /** @use HasFactory<TestimonialFactory> */
    use HasFactory;

    protected function imagePathAttribute(): string
    {
        return 'avatar_path';
    }

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'position' => 'integer',
        ];
    }
}
