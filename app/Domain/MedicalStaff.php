<?php

namespace App\Domain;

use InvalidArgumentException;

/**
 * Abstract parent class untuk seluruh tenaga medis rumah sakit.
 * Menerapkan konsep Abstraction, Encapsulation, Constructor/Destructor,
 * Static property/method, serta Final method.
 */
abstract class MedicalStaff
{
    private string $name;
    private float $baseServiceFee;
    protected string $specialization;

    private static int $totalCreated = 0;
    private static int $activeInstances = 0;

    public function __construct(string $name, string $specialization, float $baseServiceFee = 50000.0)
    {
        $this->setName($name);
        $this->setSpecialization($specialization);
        $this->setBaseServiceFee($baseServiceFee);

        self::$totalCreated++;
        self::$activeInstances++;
    }

    public function __destruct()
    {
        if (self::$activeInstances > 0) {
            self::$activeInstances--;
        }
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): void
    {
        $trimmed = trim($name);
        if ($trimmed === '') {
            throw new InvalidArgumentException('Nama tenaga medis tidak boleh kosong.');
        }

        $this->name = $trimmed;
    }

    public function getSpecialization(): string
    {
        return $this->specialization;
    }

    public function setSpecialization(string $specialization): void
    {
        $trimmed = trim($specialization);
        if ($trimmed === '') {
            throw new InvalidArgumentException('Bidang spesialisasi tidak boleh kosong.');
        }

        $this->specialization = $trimmed;
    }

    public function getBaseServiceFee(): float
    {
        return $this->baseServiceFee;
    }

    public function setBaseServiceFee(float $baseServiceFee): void
    {
        if ($baseServiceFee < 0) {
            throw new InvalidArgumentException('Tarif layanan dasar tidak boleh bernilai negatif.');
        }

        $this->baseServiceFee = $baseServiceFee;
    }

    final public function getIdentitySummary(): string
    {
        return sprintf('%s (%s — %s)', $this->name, $this->getRoleLabel(), $this->specialization);
    }

    public static function getTotalCreated(): int
    {
        return self::$totalCreated;
    }

    public static function getActiveInstances(): int
    {
        return self::$activeInstances;
    }

    abstract public function getDuty(): string;

    abstract public function calculateServiceFee(): float;

    abstract public function getRoleLabel(): string;
}
