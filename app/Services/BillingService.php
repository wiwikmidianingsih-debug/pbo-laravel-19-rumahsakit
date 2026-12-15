<?php

namespace App\Services;

use App\Domain\GeneralNurse;
use App\Domain\MedicalStaff;
use App\Domain\SpecialistDoctor;
use App\Exceptions\BillingException;
use App\Interfaces\BillingInterface;
use App\Models\Billing;
use App\Models\Visit;
use App\Traits\HasMedicalLog;

final class BillingService implements BillingInterface
{
    use HasMedicalLog;

    public const DEFAULT_ADMIN_FEE = 15000.0;

    public function resolveMedicalStaff(Visit $visit): MedicalStaff
    {
        $visit->loadMissing(['doctor', 'poli']);
        $doctor = $visit->doctor;
        $poliName = $visit->poli?->name ?? 'Poliklinik Umum';

        if ($doctor && $doctor->staff_type === 'specialist') {
            return new SpecialistDoctor(
                $doctor->name,
                $doctor->specialization,
                (float) $doctor->consultation_fee,
                $doctor->sip,
                25000.0
            );
        }

        return new GeneralNurse(
            $doctor?->name ?? 'Tenaga Medis Umum',
            $doctor?->specialization ?? 'Pelayanan Umum',
            (float) ($doctor?->consultation_fee ?? 50000.0),
            $poliName,
            0.0
        );
    }

    public function calculateBreakdown(Visit $visit): array
    {
        $visit->loadMissing(['doctor', 'poli']);
        $staff = $this->resolveMedicalStaff($visit);

        $poliBaseFee = (float) ($visit->poli?->base_fee ?? 75000.0);
        $staffFee = $staff->calculateServiceFee();
        $consultationFee = $poliBaseFee + $staffFee;
        $adminFee = self::DEFAULT_ADMIN_FEE;
        $total = $consultationFee + $adminFee;

        return [
            'staff_role' => $staff->getRoleLabel(),
            'staff_duty' => $staff->getDuty(),
            'poli_base_fee' => $poliBaseFee,
            'staff_fee' => $staffFee,
            'consultation_fee' => $consultationFee,
            'admin_fee' => $adminFee,
            'total' => $total,
        ];
    }

    public function calculateTotal(Visit $visit): float
    {
        return $this->calculateBreakdown($visit)['total'];
    }

    public function getPaymentStatus(Visit $visit): string
    {
        return $visit->billing?->status ?? Billing::STATUS_UNPAID;
    }

    public function markAsPaid(Billing $billing, string $paymentMethod, ?string $notes = null): Billing
    {
        if ($billing->status === Billing::STATUS_PAID) {
            throw new BillingException('Tagihan dengan nomor ' . $billing->invoice_number . ' sudah berstatus Lunas.');
        }

        if (!in_array($paymentMethod, Billing::PAYMENT_METHODS, true)) {
            throw new BillingException('Metode pembayaran "' . $paymentMethod . '" tidak didukung.');
        }

        $billing->update([
            'payment_method' => $paymentMethod,
            'status' => Billing::STATUS_PAID,
            'paid_at' => now(),
            'notes' => $notes,
        ]);

        $this->writeMedicalLog('Pembayaran tagihan diselesaikan.', [
            'invoice_number' => $billing->invoice_number,
            'amount' => $billing->amount,
            'method' => $paymentMethod,
        ]);

        return $billing->fresh();
    }

    public static function generateInvoiceNumber(int $visitId, string $visitDate): string
    {
        $dateSlug = date('Ymd', strtotime($visitDate));

        return sprintf('INV-%s-%03d', $dateSlug, $visitId);
    }

    public static function formatRupiah(float $amount): string
    {
        return 'Rp' . number_format($amount, 0, ',', '.');
    }
}
