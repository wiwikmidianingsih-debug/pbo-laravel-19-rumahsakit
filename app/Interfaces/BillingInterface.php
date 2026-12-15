<?php

namespace App\Interfaces;

use App\Models\Billing;
use App\Models\Visit;

interface BillingInterface
{
    public function calculateTotal(Visit $visit): float;

    public function calculateBreakdown(Visit $visit): array;

    public function getPaymentStatus(Visit $visit): string;

    public function markAsPaid(Billing $billing, string $paymentMethod, ?string $notes = null): Billing;
}
