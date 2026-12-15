<?php

namespace Tests\Feature;

use App\Exceptions\BillingException;
use App\Exceptions\ScheduleUnavailableException;
use App\Interfaces\BillingInterface;
use App\Models\Billing;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Poli;
use App\Models\Schedule;
use App\Models\User;
use App\Models\Visit;
use App\Services\VisitService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HospitalSystemTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_public_frontend_pages_load_cleanly(): void
    {
        $this->assertFileExists(public_path('images/rs.jpeg'));
        $this->get('/')->assertStatus(200)->assertSee('RS Sehat')->assertSee('images/rs.jpeg')->assertDontSee('Berbasis Laravel 13 & PBO');
        $this->get('/profil')->assertStatus(200)->assertSee('Profil RS Sehat Sentosa')->assertDontSee('Implementasi Polymorphism');
        $this->get('/dokter')->assertStatus(200)->assertSee('Katalog Dokter');
        $this->get('/poli')->assertStatus(200)->assertSee('Poli Umum');
        $this->get('/jadwal')->assertStatus(200)->assertSee('Jadwal Praktik');
        $this->get('/antrean')->assertStatus(200)->assertSee('Monitor Antrean');
        $this->get('/kontak')->assertStatus(200)->assertSee('Kontak');
    }

    public function test_public_register_creates_patient_and_user(): void
    {
        $response = $this->post('/register', [
            'nik' => '1871999988887777',
            'name' => 'Dewi Lestari',
            'gender' => 'P',
            'birth_date' => '2000-05-10',
            'phone' => '081900112233',
            'address' => 'Jl. Melati No. 5, Bandar Lampung',
            'email' => 'dewi@rumahsakit.test',
            'password' => '908172',
            'password_confirmation' => '908172',
        ]);

        $response->assertRedirect(route('my-visits.create'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('patients', ['nik' => '1871999988887777', 'name' => 'Dewi Lestari']);
        $this->assertDatabaseHas('users', ['email' => 'dewi@rumahsakit.test', 'role' => 'pasien']);
    }

    public function test_admin_can_manage_users_with_flexible_passwords(): void
    {
        $admin = User::where('email', 'admin@rumahsakit.test')->firstOrFail();

        $this->actingAs($admin)->get(route('users.index'))->assertStatus(200)->assertSee('Kelola Akun Pengguna');

        $this->actingAs($admin)->post(route('users.store'), [
            'name' => 'Petugas Pendaftaran',
            'email' => 'petugas@rumahsakit.test',
            'role' => 'admin',
            'password' => '778899',
            'password_confirmation' => '778899',
        ])->assertRedirect(route('users.index'));

        $this->assertDatabaseHas('users', [
            'email' => 'petugas@rumahsakit.test',
            'role' => 'admin',
        ]);
    }

    public function test_role_access_control_prevents_patient_from_admin_routes(): void
    {
        $patientUser = User::where('email', 'pasien@rumahsakit.test')->firstOrFail();

        $this->actingAs($patientUser)
            ->get('/dashboard')
            ->assertStatus(200)
            ->assertSee('Selamat Datang');

        $this->actingAs($patientUser)
            ->get('/patients')
            ->assertStatus(403);

        $this->actingAs($patientUser)
            ->get('/billings')
            ->assertStatus(403);
    }

    public function test_admin_can_crud_doctor_and_update_with_same_sip(): void
    {
        $admin = User::where('email', 'admin@rumahsakit.test')->firstOrFail();
        $poli = Poli::firstOrFail();
        $doctor = Doctor::firstOrFail();

        $this->actingAs($admin)
            ->put(route('doctors.update', $doctor), [
                'poli_id' => $poli->id,
                'name' => $doctor->name,
                'specialization' => $doctor->specialization,
                'staff_type' => $doctor->staff_type,
                'consultation_fee' => 65000,
                'phone' => $doctor->phone,
                'sip' => $doctor->sip,
            ])
            ->assertRedirect(route('doctors.index'));

        $this->assertDatabaseHas('doctors', [
            'id' => $doctor->id,
            'consultation_fee' => 65000,
        ]);
    }

    public function test_visit_service_creates_queue_billing_and_enforces_business_rules(): void
    {
        $visitService = $this->app->make(VisitService::class);
        $billingService = $this->app->make(BillingInterface::class);

        $poli = Poli::where('code', 'GIG')->firstOrFail();
        $doctor = Doctor::where('poli_id', $poli->id)->firstOrFail();

        // Buat jadwal khusus hari Senin dengan kuota 1 untuk menguji kuota & pembatalan
        $schedule = Schedule::create([
            'doctor_id' => $doctor->id,
            'day' => 'Senin',
            'start_time' => '14:00:00',
            'end_time' => '16:00:00',
            'quota' => 1,
        ]);

        // Cari tanggal hari Senin berikutnya
        $nextMonday = date('Y-m-d', strtotime('next monday'));
        $nextTuesday = date('Y-m-d', strtotime('next tuesday'));

        $patient1 = Patient::findOrFail(1);
        $patient2 = Patient::findOrFail(2);

        // 1. Salah hari harus melempar ScheduleUnavailableException
        try {
            $visitService->register([
                'patient_id' => $patient1->id,
                'schedule_id' => $schedule->id,
                'visit_date' => $nextTuesday,
                'complaint' => 'Sakit gigi',
            ]);
            $this->fail('Seharusnya melempar ScheduleUnavailableException ketika hari tidak cocok.');
        } catch (ScheduleUnavailableException $e) {
            $this->assertStringContainsString('Selasa', $e->getMessage());
        }

        // 2. Pendaftaran valid pada hari Senin
        $visit1 = $visitService->register([
            'patient_id' => $patient1->id,
            'schedule_id' => $schedule->id,
            'visit_date' => $nextMonday,
            'complaint' => 'Tambal gigi geraham',
        ]);

        $this->assertSame(1, $visit1->queue_number);
        $this->assertNotNull($visit1->billing);
        $this->assertSame(190000.0, (float) $visit1->billing->amount); // 100k poli + 75k doc + 15k admin

        // 3. Kuota penuh melempar ScheduleUnavailableException
        try {
            $visitService->register([
                'patient_id' => $patient2->id,
                'schedule_id' => $schedule->id,
                'visit_date' => $nextMonday,
                'complaint' => 'Kontrol gigi',
            ]);
            $this->fail('Seharusnya melempar ScheduleUnavailableException saat kuota penuh.');
        } catch (ScheduleUnavailableException $e) {
            $this->assertStringContainsString('penuh', $e->getMessage());
        }

        // 4. Setelah visit1 dibatalkan, patient2 bisa mendaftar tanpa bentrok queue_number
        $visitService->updateVisitStatus($visit1, Visit::STATUS_CANCELLED);
        $visit2 = $visitService->register([
            'patient_id' => $patient2->id,
            'schedule_id' => $schedule->id,
            'visit_date' => $nextMonday,
            'complaint' => 'Pembersihan karang gigi',
        ]);

        $this->assertSame(2, $visit2->queue_number);

        // 5. Pelunasan tagihan dan proteksi double-pay via BillingException
        $paid = $billingService->markAsPaid($visit2->billing, 'QRIS', 'Lunas via test');
        $this->assertSame(Billing::STATUS_PAID, $paid->status);

        $this->expectException(BillingException::class);
        $billingService->markAsPaid($paid, 'Tunai');
    }

    public function test_patient_can_view_own_ticket_but_not_other_patient_ticket(): void
    {
        $patient1User = User::where('email', 'pasien@rumahsakit.test')->firstOrFail();
        $patient2User = User::where('email', 'siti@rumahsakit.test')->firstOrFail();

        $visitOfPatient1 = Visit::where('patient_id', $patient1User->patient_id)->firstOrFail();

        $this->actingAs($patient1User)
            ->get(route('visits.ticket', $visitOfPatient1))
            ->assertStatus(200)
            ->assertSee($visitOfPatient1->queue_code);

        $this->actingAs($patient2User)
            ->get(route('visits.ticket', $visitOfPatient1))
            ->assertStatus(403);
    }

    public function test_admin_pages_and_reports_render_cleanly(): void
    {
        $admin = User::where('email', 'admin@rumahsakit.test')->firstOrFail();

        $this->actingAs($admin)->get(route('dashboard'))->assertStatus(200)->assertSee('Dashboard Pengelola')->assertSee('images/rs.jpeg');
        $this->actingAs($admin)->get(route('patients.index'))->assertStatus(200)->assertSee('Ahmad Fauzi');
        $this->actingAs($admin)->get(route('polis.index'))->assertStatus(200)->assertSee('Poli Umum');
        $this->actingAs($admin)->get(route('doctors.index'))->assertStatus(200)->assertSee('dr. Andi Pratama');
        $this->actingAs($admin)->get(route('schedules.index'))->assertStatus(200)->assertSee('Jadwal Praktik');
        $this->actingAs($admin)->get(route('visits.index'))->assertStatus(200)->assertSee('Data Kunjungan');
        $this->actingAs($admin)->get(route('billings.index'))->assertStatus(200)->assertSee('Administrasi');
        $this->actingAs($admin)->get(route('reports'))->assertStatus(200)->assertSee('Laporan Rekapitulasi');
        $this->assertGreaterThanOrEqual(10, Poli::count());
        $this->assertGreaterThanOrEqual(12, Doctor::count());

        $billing = Billing::firstOrFail();
        $this->actingAs($admin)->get(route('billings.receipt', $billing))->assertStatus(200)->assertSee($billing->invoice_number);
    }

    public function test_public_filters_and_queue_tracking_work(): void
    {
        $poli = Poli::where('code', 'UMU')->firstOrFail();
        $visit = Visit::firstOrFail();

        $this->get(route('public.doctors', ['q' => 'Nadia']))->assertStatus(200)->assertSee('dr. Nadia Kusuma');
        $this->get(route('public.polis', ['q' => 'Jantung']))->assertStatus(200)->assertSee('Poli Jantung');
        $this->get(route('public.schedules', ['poli_id' => $poli->id]))->assertStatus(200)->assertSee('dr. Andi Pratama');
        $this->get(route('public.queue', ['code' => $visit->queue_code]))
            ->assertStatus(200)
            ->assertSee('Hasil Pelacakan Antrean')
            ->assertSee($visit->queue_code);
    }

    public function test_patient_can_access_visits_create_and_cancel_waiting_visit(): void
    {
        $patientUser = User::where('email', 'pasien@rumahsakit.test')->firstOrFail();
        $poli = Poli::where('code', 'GIG')->firstOrFail();
        $doctor = Doctor::where('poli_id', $poli->id)->firstOrFail();
        $schedule = Schedule::where('doctor_id', $doctor->id)->firstOrFail();
        $nextTuesday = date('Y-m-d', strtotime('next tuesday'));

        $this->actingAs($patientUser)
            ->get(route('my-visits.create', ['schedule_id' => $schedule->id]))
            ->assertStatus(200)
            ->assertSee('Pendaftaran Kunjungan Berobat');

        $response = $this->actingAs($patientUser)->post(route('my-visits.store'), [
            'schedule_id' => $schedule->id,
            'visit_date' => $nextTuesday,
            'complaint' => 'Gigi geraham ngilu saat minum dingin',
        ]);

        $createdVisit = Visit::where('patient_id', $patientUser->patient_id)
            ->where('schedule_id', $schedule->id)
            ->latest('id')
            ->firstOrFail();

        $response->assertRedirect(route('visits.ticket', $createdVisit));

        $this->actingAs($patientUser)
            ->patch(route('visits.cancel', $createdVisit))
            ->assertRedirect();

        $this->assertDatabaseHas('visits', [
            'id' => $createdVisit->id,
            'status' => Visit::STATUS_CANCELLED,
        ]);
    }
}
