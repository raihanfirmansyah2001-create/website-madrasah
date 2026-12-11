<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class PpdbRegistration extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'period_id',
        'verified_by',
        'registration_number',
        'full_name',
        'nisn',
        'nik',
        'gender',
        'birth_place',
        'birth_date',
        'origin_school',
        'track',
        'parent_name',
        'whatsapp_number',
        'parent_email',
        'address',
        'status',
        'observation_schedule',
        'verifier_notes',
        'verified_at',
    ];

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'observation_schedule' => 'datetime',
            'verified_at' => 'datetime',
        ];
    }

    public function period(): BelongsTo
    {
        return $this->belongsTo(PpdbPeriod::class, 'period_id');
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(PpdbDocument::class, 'registration_id');
    }

    public function trackLabel(): string
    {
        return match ($this->track) {
            'prestasi' => 'Jalur Prestasi Akademik',
            'tahfidz' => 'Jalur Tahfidz Al-Qur\'an',
            default => 'Reguler',
        };
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'pending' => 'Menunggu Verifikasi',
            'revision' => 'Perbaikan Berkas',
            'verified' => 'Terverifikasi',
            'accepted' => 'Diterima',
            'waitlist' => 'Cadangan',
            'rejected' => 'Tidak Diterima',
            default => ucfirst($this->status),
        };
    }

    public function statusBadgeClasses(): string
    {
        return match ($this->status) {
            'verified', 'accepted' => 'bg-tertiary-95 text-teal-deep',
            'pending', 'revision', 'waitlist' => 'bg-gold-soft text-on-gold-soft',
            'rejected' => 'bg-error/10 text-error',
            default => 'bg-light-blue text-primary-navy',
        };
    }
}
