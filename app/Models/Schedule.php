<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Schedule extends Model
{
    public const DAYS = [
        'Senin',
        'Selasa',
        'Rabu',
        'Kamis',
        'Jumat',
        'Sabtu',
    ];

    protected $fillable = [
        'doctor_id',
        'day',
        'start_time',
        'end_time',
        'quota',
    ];

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    public function visits(): HasMany
    {
        return $this->hasMany(Visit::class);
    }

    public function activeCountForDate(string $date): int
    {
        return $this->visits()
            ->whereDate('visit_date', $date)
            ->where('status', '!=', Visit::STATUS_CANCELLED)
            ->count();
    }

    public function remainingQuotaForDate(string $date): int
    {
        return max(0, $this->quota - $this->activeCountForDate($date));
    }

    public static function dayNameFromDate(string $date): string
    {
        $map = [
            0 => 'Minggu',
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
        ];

        $dayIndex = (int) date('w', strtotime($date));

        return $map[$dayIndex] ?? 'Senin';
    }
}
