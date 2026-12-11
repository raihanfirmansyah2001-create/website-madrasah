<?php

namespace App\Models;

use App\Models\Concerns\ResolvesAssetUrl;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Document extends Model
{
    use ResolvesAssetUrl;

    protected $fillable = [
        'category_id',
        'uploaded_by',
        'title',
        'slug',
        'description',
        'file_path',
        'file_ext',
        'file_size_kb',
        'download_count',
        'published_date',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'published_date' => 'date',
            'is_published' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true)->orderByDesc('published_date')->orderByDesc('id');
    }

    public function getFileUrlAttribute(): string
    {
        return $this->resolvePublicMediaUrl($this->file_path);
    }
}
