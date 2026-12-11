<?php

namespace App\Models;

use App\Models\Concerns\ResolvesAssetUrl;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Teacher extends Model
{
    use SoftDeletes, ResolvesAssetUrl;

    protected $fillable = [
        'nip',
        'full_name',
        'position',
        'category',
        'specialization',
        'bio',
        'photo_path',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }

    public function getPhotoUrlAttribute(): string
    {
        return $this->resolvePublicMediaUrl($this->photo_path, 'images/seed/teacher-male.jpg');
    }
}
