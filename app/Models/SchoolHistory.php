<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolHistory extends Model
{
    protected $fillable = [
        'year_label',
        'title',
        'description',
        'badge_color',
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
}
