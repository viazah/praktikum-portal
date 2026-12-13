<?php

namespace App\Models;

use App\Models\Concerns\HasConfiguredImageUrl;
use Database\Factories\PageFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['type', 'title', 'slug', 'content', 'image_path', 'status'])]
class Page extends Model
{
    use HasConfiguredImageUrl;

    /** @use HasFactory<PageFactory> */
    use HasFactory;

    public const TYPE_WELCOME = 'welcome';

    public const TYPE_VISION = 'vision';

    public const TYPE_MISSION = 'mission';

    public const STATUS_DRAFT = 'draft';

    public const STATUS_PUBLISHED = 'published';
}
