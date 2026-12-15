<?php

namespace App\Services;

use App\Domain\GeneralNurse;
use App\Domain\MedicalStaff;
use App\Domain\SpecialistDoctor;
use App\Models\Doctor;

/**
 * Service untuk mendemonstrasikan Polymorphism pada hirarki MedicalStaff
 * berdasarkan data tenaga medis di database.
 */
class StaffDirectoryService
{
    /**
     * @return MedicalStaff[]
     */
    public function buildMedicalStaffProfiles(): array
    {
        $profiles = [];
        $doctors = Doctor::with('poli')->orderBy('name')->get();

        foreach ($doctors as $doctor) {
            if ($doctor->staff_type === 'specialist') {
                $profiles[] = new SpecialistDoctor(
                    $doctor->name,
                    $doctor->specialization,
                    (float) $doctor->consultation_fee,
                    $doctor->sip,
                    25000.0
                );
            } else {
                $profiles[] = new GeneralNurse(
                    $doctor->name,
                    $doctor->specialization,
                    (float) $doctor->consultation_fee,
                    $doctor->poli?->name ?? 'Poli Umum',
                    0.0
                );
            }
        }

        // Contoh perawat pendamping poliklinik untuk memperlihatkan polymorphism antar child class
        $profiles[] = new GeneralNurse(
            'Ns. Ratna Dewi, S.Kep',
            'Keperawatan Rawat Jalan',
            45000.0,
            'Poliklinik Terpadu & Triase',
            15000.0
        );

        return $profiles;
    }
}
