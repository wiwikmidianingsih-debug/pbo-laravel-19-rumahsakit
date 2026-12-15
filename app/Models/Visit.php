<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Visit extends Model
{
    public const STATUS_WAITING = 'Menunggu';
    public const STATUS_EXAMINED = 'Diperiksa';
    public const STATUS_DONE = 'Selesai';
    public const STATUS_CANCELLED = 'Dibatalkan';

    public const STATUSES = [
        self::STATUS_WAITING,
        self::STATUS_EXAMINED,
        self::STATUS_DONE,
        self::STATUS_CANCELLED,
    ];

    protected $fillable = [
        'queue_code',
        'patient_id',
        'doctor_id',
        'poli_id',
        'schedule_id',
        'visit_date',
        'queue_number',
        'complaint',
        'diagnosis',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'visit_date' => 'date',
        ];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    public function poli(): BelongsTo
    {
        return $this->belongsTo(Poli::class);
    }

    public function schedule(): BelongsTo
    {
        return $this->belongsTo(Schedule::class);
    }

    public function billing(): HasOne
    {
        return $this->hasOne(Billing::class);
    }

    public static function getStatusBadgeClass(string $status): string
    {
        return match ($status) {
            self::STATUS_WAITING => 'bg-warning-subtle text-warning-emphasis border border-warning-subtle',
            self::STATUS_EXAMINED => 'bg-info-subtle text-info-emphasis border border-info-subtle',
            self::STATUS_DONE => 'bg-success-subtle text-success-emphasis border border-success-subtle',
            self::STATUS_CANCELLED => 'bg-danger-subtle text-danger-emphasis border border-danger-subtle',
            default => 'bg-secondary-subtle text-secondary-emphasis',
        };
    }
}
