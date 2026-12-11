<?php

namespace App\Models;

use App\Models\Concerns\ResolvesAssetUrl;
use Illuminate\Database\Eloquent\Model;

class OrganizationStructure extends Model
{
    use ResolvesAssetUrl;

    protected $fillable = [
        'level',
        'unit_label',
        'person_name',
        'role_description',
        'photo_path',
        'accent_color',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'level' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('level')->orderBy('sort_order');
    }

    public function getPhotoUrlAttribute(): ?string
    {
        return $this->resolvePublicMediaUrl($this->photo_path);
    }
}
