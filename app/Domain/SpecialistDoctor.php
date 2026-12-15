<?php

namespace App\Domain;

use InvalidArgumentException;

/**
 * Child class untuk Dokter Spesialis / Dokter Poli.
 * Meng-override method abstrak dari MedicalStaff (Polymorphism).
 */
class SpecialistDoctor extends MedicalStaff
{
    private string $sipNumber;
    private float $specialistAllowance;

    public function __construct(
        string $name,
        string $specialization,
        float $baseServiceFee = 75000.0,
        string $sipNumber = '-',
        float $specialistAllowance = 25000.0
    ) {
        parent::__construct($name, $specialization, $baseServiceFee);
        $this->setSipNumber($sipNumber);
        $this->setSpecialistAllowance($specialistAllowance);
    }

    public function getSipNumber(): string
    {
        return $this->sipNumber;
    }

    public function setSipNumber(string $sipNumber): void
    {
        $trimmed = trim($sipNumber);
        $this->sipNumber = $trimmed === '' ? '-' : $trimmed;
    }

    public function getSpecialistAllowance(): float
    {
        return $this->specialistAllowance;
    }

    public function setSpecialistAllowance(float $specialistAllowance): void
    {
        if ($specialistAllowance < 0) {
            throw new InvalidArgumentException('Tunjangan spesialis tidak boleh negatif.');
        }

        $this->specialistAllowance = $specialistAllowance;
    }

    public function getDuty(): string
    {
        return 'Melakukan pemeriksaan medis, diagnosis lanjutan, dan tindakan klinis di bidang ' . $this->specialization . '.';
    }

    public function calculateServiceFee(): float
    {
        return $this->getBaseServiceFee() + $this->specialistAllowance;
    }

    public function getRoleLabel(): string
    {
        return 'Dokter Spesialis';
    }
}
