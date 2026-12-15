<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Billing extends Model
{
    public const STATUS_UNPAID = 'Belum Dibayar';
    public const STATUS_PAID = 'Lunas';

    public const PAYMENT_METHODS = [
        'Tunai',
        'Transfer Bank',
        'QRIS',
        'BPJS Kesehatan',
    ];

    protected $fillable = [
        'invoice_number',
        'visit_id',
        'consultation_fee',
        'admin_fee',
        'amount',
        'payment_method',
        'status',
        'paid_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'paid_at' => 'datetime',
            'consultation_fee' => 'decimal:2',
            'admin_fee' => 'decimal:2',
            'amount' => 'decimal:2',
        ];
    }

    public function visit(): BelongsTo
    {
        return $this->belongsTo(Visit::class);
    }

    public static function getStatusBadgeClass(string $status): string
    {
        return $status === self::STATUS_PAID
            ? 'bg-success-subtle text-success-emphasis border border-success-subtle'
            : 'bg-warning-subtle text-warning-emphasis border border-warning-subtle';
    }
}
