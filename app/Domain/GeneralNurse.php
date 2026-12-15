<?php

namespace App\Domain;

use InvalidArgumentException;

/**
 * Child class untuk Perawat Umum / Tenaga Medis Pendukung Poli.
 * Meng-override method abstrak dari MedicalStaff (Polymorphism).
 */
class GeneralNurse extends MedicalStaff
{
    private string $assignedUnit;
    private float $nursingCareFee;

    public function __construct(
        string $name,
        string $specialization,
        float $baseServiceFee = 40000.0,
        string $assignedUnit = 'Poliklinik Rawat Jalan',
        float $nursingCareFee = 10000.0
    ) {
        parent::__construct($name, $specialization, $baseServiceFee);
        $this->setAssignedUnit($assignedUnit);
        $this->setNursingCareFee($nursingCareFee);
    }

    public function getAssignedUnit(): string
    {
        return $this->assignedUnit;
    }

    public function setAssignedUnit(string $assignedUnit): void
    {
        $trimmed = trim($assignedUnit);
        if ($trimmed === '') {
            throw new InvalidArgumentException('Unit tugas perawat tidak boleh kosong.');
        }

        $this->assignedUnit = $trimmed;
    }

    public function getNursingCareFee(): float
    {
        return $this->nursingCareFee;
    }

    public function setNursingCareFee(float $nursingCareFee): void
    {
        if ($nursingCareFee < 0) {
            throw new InvalidArgumentException('Biaya asuhan keperawatan tidak boleh negatif.');
        }

        $this->nursingCareFee = $nursingCareFee;
    }

    public function getDuty(): string
    {
        return 'Melakukan triase awal, pemeriksaan tanda vital, dan pemantauan pasien pada unit ' . $this->assignedUnit . ' (' . $this->specialization . ').';
    }

    public function calculateServiceFee(): float
    {
        return $this->getBaseServiceFee() + $this->nursingCareFee;
    }

    public function getRoleLabel(): string
    {
        return 'Tenaga Medis / Perawat';
    }
}
