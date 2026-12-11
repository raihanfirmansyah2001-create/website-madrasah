<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = [
        'module_type',
        'name',
        'slug',
        'badge_style',
    ];

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    public function announcements(): HasMany
    {
        return $this->hasMany(Announcement::class);
    }

    public function agendas(): HasMany
    {
        return $this->hasMany(Agenda::class);
    }

    public function galleries(): HasMany
    {
        return $this->hasMany(Gallery::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class);
    }

    public function badgeClasses(): string
    {
        return match ($this->badge_style) {
            'gold' => 'bg-gold-soft text-on-gold-soft',
            'teal' => 'bg-tertiary-95 text-teal-deep',
            'navy' => 'bg-primary-90 text-primary-navy',
            default => 'bg-light-blue text-primary-navy',
        };
    }

    public function moduleLabel(): string
    {
        return match ($this->module_type) {
            'post' => 'Berita & Artikel',
            'announcement' => 'Pengumuman',
            'agenda' => 'Agenda Kegiatan',
            'gallery' => 'Galeri',
            'document' => 'Dokumen Resmi',
            default => ucfirst($this->module_type),
        };
    }
}
