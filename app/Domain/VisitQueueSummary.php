<?php

namespace App\Domain;

/**
 * Domain object untuk ringkasan papan antrean poliklinik per hari.
 */
class VisitQueueSummary
{
    public function __construct(
        private int $poliId,
        private ?string $poliCode,
        private ?string $poliName,
        private ?string $currentQueueCode,
        private ?int $currentQueueNumber,
        private int $waitingCount,
        private int $completedCount,
        private int $avgMinutesPerPatient = 15
    ) {}

    public function getPoliId(): int
    {
        return $this->poliId;
    }

    public function getPoliCode(): string
    {
        return $this->poliCode;
    }

    public function getPoliName(): string
    {
        return $this->poliName;
    }

    public function getCurrentQueueCode(): ?string
    {
        return $this->currentQueueCode;
    }

    public function getCurrentQueueNumber(): ?int
    {
        return $this->currentQueueNumber;
    }

    public function getWaitingCount(): int
    {
        return $this->waitingCount;
    }

    public function getCompletedCount(): int
    {
        return $this->completedCount;
    }

    public function getEstimatedWaitMinutes(): int
    {
        return $this->waitingCount * $this->avgMinutesPerPatient;
    }
}
