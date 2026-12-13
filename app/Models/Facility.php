<?php

namespace App\Models;

use App\Models\Concerns\HasConfiguredImageUrl;
use Database\Factories\FacilityFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'slug', 'description', 'image_path', 'is_active', 'position'])]
class Facility extends Model
{
    use HasConfiguredImageUrl;

    /** @use HasFactory<FacilityFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'position' => 'integer',
        ];
    }
}
