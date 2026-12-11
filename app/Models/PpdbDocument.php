<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PpdbDocument extends Model
{
    protected $fillable = [
        'registration_id',
        'document_type',
        'original_name',
        'storage_path',
        'mime_type',
        'file_size_kb',
    ];

    public function registration(): BelongsTo
    {
        return $this->belongsTo(PpdbRegistration::class, 'registration_id');
    }

    public function typeLabel(): string
    {
        return match ($this->document_type) {
            'photo' => 'Pas Foto 3x4',
            'kk' => 'Kartu Keluarga (KK)',
            'akta' => 'Akta Kelahiran',
            'rapor' => 'Rapor / SKL',
            'sertifikat_prestasi' => 'Sertifikat Prestasi',
            default => ucfirst($this->document_type),
        };
    }
}
