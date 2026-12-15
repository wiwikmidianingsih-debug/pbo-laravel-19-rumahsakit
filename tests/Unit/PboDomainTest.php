<?php

namespace Tests\Unit;

use App\Domain\GeneralNurse;
use App\Domain\MedicalStaff;
use App\Domain\PatientRegistration;
use App\Domain\SpecialistDoctor;
use App\Interfaces\BillingInterface;
use App\Services\BillingService;
use App\Services\VisitService;
use InvalidArgumentException;
use ReflectionClass;
use Tests\TestCase;

class PboDomainTest extends TestCase
{
    public function test_medical_staff_is_abstract_and_tracks_instances(): void
    {
        $reflection = new ReflectionClass(MedicalStaff::class);
        $this->assertTrue($reflection->isAbstract());

        $beforeCount = MedicalStaff::getTotalCreated();

        $doctor = new SpecialistDoctor('dr. Budi, Sp.PD', 'Penyakit Dalam', 100000.0, 'SIP-100', 25000.0);
        $nurse = new GeneralNurse('Ns. Sari', 'Keperawatan', 40000.0, 'Poli Umum', 10000.0);

        $this->assertSame($beforeCount + 2, MedicalStaff::getTotalCreated());
        $this->assertSame('Dokter Spesialis', $doctor->getRoleLabel());
        $this->assertSame('Tenaga Medis / Perawat', $nurse->getRoleLabel());

        // Polymorphism: berbeda implementasi calculateServiceFee & getDuty
        $this->assertSame(125000.0, $doctor->calculateServiceFee());
        $this->assertSame(50000.0, $nurse->calculateServiceFee());
        $this->assertStringContainsString('diagnosis lanjutan', $doctor->getDuty());
        $this->assertStringContainsString('triase awal', $nurse->getDuty());

        // Final method
        $this->assertStringContainsString('dr. Budi, Sp.PD', $doctor->getIdentitySummary());
    }

    public function test_encapsulation_validates_setters(): void
    {
        $doctor = new SpecialistDoctor('dr. Andi', 'Umum', 50000.0);
        $doctor->setName('dr. Andi Pratama');
        $this->assertSame('dr. Andi Pratama', $doctor->getName());

        $this->expectException(InvalidArgumentException::class);
        $doctor->setBaseServiceFee(-1000);
    }

    public function test_patient_registration_encapsulation(): void
    {
        $registration = new PatientRegistration(7, '2026-12-14', 'Demam tinggi');

        $this->assertSame(7, $registration->getPatientId());
        $this->assertSame('2026-12-14', $registration->getVisitDate());
        $this->assertSame('Demam tinggi', $registration->getComplaint());
    }

    public function test_static_helpers_and_billing_interface_binding(): void
    {
        $this->assertSame('Rp150.000', BillingService::formatRupiah(150000));
        $this->assertSame('UMU-20261214-003', VisitService::generateQueueCode('umu', '2026-12-14', 3));

        $resolved = $this->app->make(BillingInterface::class);
        $this->assertInstanceOf(BillingService::class, $resolved);
    }
}
