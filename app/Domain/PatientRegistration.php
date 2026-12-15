<?php

namespace App\Domain;

use App\Traits\HasMedicalLog;
use InvalidArgumentException;

/**
 * Domain object untuk merepresentasikan sesi pendaftaran kunjungan pasien.
 * Menerapkan Encapsulation, Constructor, Destructor, dan Trait.
 */
class PatientRegistration
{
    use HasMedicalLog;

    private int $patientId;
    private string $visitDate;
    private string $complaint;
    private bool $completed = false;

    public function __construct(int $patientId, string $visitDate, string $complaint = '')
    {
        $this->setPatientId($patientId);
        $this->setVisitDate($visitDate);
        $this->setComplaint($complaint);
    }

    public function __destruct()
    {
        if ($this->completed) {
            $this->writeMedicalLog('Sesi objek PatientRegistration selesai dibersihkan.', [
                'patient_id' => $this->patientId,
                'visit_date' => $this->visitDate,
            ]);
        }
    }

    public function getPatientId(): int
    {
        return $this->patientId;
    }

    public function setPatientId(int $patientId): void
    {
        if ($patientId <= 0) {
            throw new InvalidArgumentException('ID pasien tidak valid.');
        }

        $this->patientId = $patientId;
    }

    public function getVisitDate(): string
    {
        return $this->visitDate;
    }

    public function setVisitDate(string $visitDate): void
    {
        if (strtotime($visitDate) === false) {
            throw new InvalidArgumentException('Format tanggal kunjungan tidak valid.');
        }

        $this->visitDate = $visitDate;
    }

    public function getComplaint(): string
    {
        return $this->complaint;
    }

    public function setComplaint(string $complaint): void
    {
        $this->complaint = trim($complaint);
    }

    public function markCompleted(): void
    {
        $this->completed = true;
    }
}
