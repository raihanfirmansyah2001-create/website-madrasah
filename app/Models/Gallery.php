<?php

namespace App\Models;

use App\Models\Concerns\ResolvesAssetUrl;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Gallery extends Model
{
    use ResolvesAssetUrl;

    protected $fillable = [
        'category_id',
        'media_type',
        'title',
        'caption',
        'image_path',
        'video_url',
        'duration_label',
        'show_on_home',
        'sort_order',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'show_on_home' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true)->orderBy('sort_order')->orderByDesc('id');
    }

    public function getImageUrlAttribute(): string
    {
        return $this->resolvePublicMediaUrl($this->image_path, 'images/seed/gallery-library.jpg');
    }

    public function getEmbedUrlAttribute(): ?string
    {
        if (! $this->video_url) {
            return null;
        }

        if (preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/|youtube\.com\/embed\/)([A-Za-z0-9_-]{6,})/', $this->video_url, $matches)) {
            return 'https://www.youtube.com/embed/'.$matches[1].'?rel=0';
        }

        return $this->video_url;
    }
}
