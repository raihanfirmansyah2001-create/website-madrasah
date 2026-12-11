<?php

namespace App\Models;

use App\Models\Concerns\ResolvesAssetUrl;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Page extends Model
{
    use SoftDeletes, ResolvesAssetUrl;

    protected $fillable = [
        'title',
        'slug',
        'subtitle',
        'excerpt',
        'content',
        'banner_path',
        'show_in_footer',
        'is_published',
        'sort_order',
        'meta_description',
    ];

    protected function casts(): array
    {
        return [
            'show_in_footer' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true)->orderBy('sort_order');
    }

    public function getBannerUrlAttribute(): ?string
    {
        return $this->resolvePublicMediaUrl($this->banner_path);
    }
}
