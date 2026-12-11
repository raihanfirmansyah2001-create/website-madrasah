<?php

namespace App\Models;

use App\Models\Concerns\ResolvesAssetUrl;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Post extends Model
{
    use SoftDeletes, ResolvesAssetUrl;

    protected $fillable = [
        'category_id',
        'author_id',
        'title',
        'slug',
        'excerpt',
        'content',
        'author_display_name',
        'thumbnail_path',
        'status',
        'published_at',
        'views_count',
        'meta_description',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published')->orderByDesc('published_at');
    }

    public function getThumbnailUrlAttribute(): string
    {
        return $this->resolvePublicMediaUrl($this->thumbnail_path, 'images/seed/news-maulid.jpg');
    }
}
