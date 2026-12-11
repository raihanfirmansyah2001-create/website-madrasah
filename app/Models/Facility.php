<?php

namespace App\Models;

use App\Models\Concerns\ResolvesAssetUrl;
use Illuminate\Database\Eloquent\Model;

class Facility extends Model
{
    use ResolvesAssetUrl;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'image_path',
        'capacity_label',
        'sort_order',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
        ];
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true)->orderBy('sort_order');
    }

    public function getImageUrlAttribute(): string
    {
        return $this->resolvePublicMediaUrl($this->image_path, 'images/seed/campus-building.jpg');
    }
}
