<?php

namespace App\Traits;

trait HasMedicalLog
{
    protected function writeMedicalLog(string $message, array $context = []): void
    {
        logger()->info('[MEDICAL LOG] ' . $message, $context);
    }
}
