<?php

namespace App\Models;

use App\Models\Concerns\HasConfiguredImageUrl;
use Database\Factories\PostFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'type', 'category', 'title', 'slug', 'summary', 'content', 'image_path', 'status', 'published_at'])]
class Post extends Model
{
    use HasConfiguredImageUrl;

    /** @use HasFactory<PostFactory> */
    use HasFactory;

    public const TYPE_NEWS = 'news';

    public const TYPE_ANNOUNCEMENT = 'announcement';

    public const STATUS_DRAFT = 'draft';

    public const STATUS_PUBLISHED = 'published';

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
