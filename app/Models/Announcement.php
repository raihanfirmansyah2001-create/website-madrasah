<?php

namespace App\Models;

use App\Models\Concerns\ResolvesAssetUrl;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Announcement extends Model
{
    use SoftDeletes, ResolvesAssetUrl;

    protected $fillable = [
        'category_id',
        'author_id',
        'title',
        'slug',
        'summary',
        'content',
        'attachment_path',
        'cta_label',
        'cta_url',
        'valid_until',
        'status',
        'is_pinned',
        'published_date',
    ];

    protected function casts(): array
    {
        return [
            'valid_until' => 'date',
            'published_date' => 'date',
            'is_pinned' => 'boolean',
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

    public function scopeActive($query)
    {
        return $query->where('status', 'active')->orderByDesc('is_pinned')->orderByDesc('published_date');
    }

    public function getAttachmentUrlAttribute(): ?string
    {
        return $this->resolvePublicMediaUrl($this->attachment_path);
    }
}
