<?php

namespace App\Services;

use App\Domain\PatientRegistration;
use App\Domain\VisitQueueSummary;
use App\Exceptions\ScheduleUnavailableException;
use App\Interfaces\BillingInterface;
use App\Models\Billing;
use App\Models\Poli;
use App\Models\Schedule;
use App\Models\Visit;
use App\Traits\HasMedicalLog;
use Illuminate\Support\Facades\DB;

class VisitService
{
    use HasMedicalLog;

    public function __construct(
        private BillingInterface $billingService
    ) {}

    public function register(array $data): Visit
    {
        return DB::transaction(function () use ($data) {
            $schedule = Schedule::with('doctor.poli')
                ->lockForUpdate()
                ->findOrFail($data['schedule_id']);

            $visitDay = Schedule::dayNameFromDate($data['visit_date']);
            if ($visitDay !== $schedule->day) {
                throw new ScheduleUnavailableException(
                    "Tanggal {$data['visit_date']} adalah hari {$visitDay}, sedangkan jadwal dokter ini hanya tersedia pada hari {$schedule->day}."
                );
            }

            $alreadyRegistered = Visit::where('patient_id', $data['patient_id'])
                ->where('schedule_id', $schedule->id)
                ->whereDate('visit_date', $data['visit_date'])
                ->where('status', '!=', Visit::STATUS_CANCELLED)
                ->exists();

            if ($alreadyRegistered) {
                throw new ScheduleUnavailableException(
                    'Pasien sudah terdaftar pada jadwal dokter dan tanggal yang sama.'
                );
            }

            $activeCount = Visit::where('schedule_id', $schedule->id)
                ->whereDate('visit_date', $data['visit_date'])
                ->where('status', '!=', Visit::STATUS_CANCELLED)
                ->count();

            if ($activeCount >= $schedule->quota) {
                throw new ScheduleUnavailableException(
                    'Kuota jadwal dokter pada tanggal tersebut sudah penuh. Silakan pilih jadwal atau tanggal lain.'
                );
            }

            $registration = new PatientRegistration(
                (int) $data['patient_id'],
                $data['visit_date'],
                $data['complaint']
            );

            $maxQueue = (int) Visit::where('schedule_id', $schedule->id)
                ->whereDate('visit_date', $data['visit_date'])
                ->max('queue_number');

            $queueNumber = $maxQueue + 1;
            $poliCode = $schedule->doctor->poli?->code ?? 'POL';
            $queueCode = self::generateQueueCode($poliCode, $registration->getVisitDate(), $queueNumber);

            $visit = Visit::create([
                'queue_code' => $queueCode,
                'patient_id' => $registration->getPatientId(),
                'doctor_id' => $schedule->doctor_id,
                'poli_id' => $schedule->doctor->poli_id,
                'schedule_id' => $schedule->id,
                'visit_date' => $registration->getVisitDate(),
                'queue_number' => $queueNumber,
                'complaint' => $registration->getComplaint(),
                'status' => Visit::STATUS_WAITING,
            ]);

            $breakdown = $this->billingService->calculateBreakdown($visit);

            Billing::create([
                'invoice_number' => BillingService::generateInvoiceNumber($visit->id, $registration->getVisitDate()),
                'visit_id' => $visit->id,
                'consultation_fee' => $breakdown['consultation_fee'],
                'admin_fee' => $breakdown['admin_fee'],
                'amount' => $breakdown['total'],
                'status' => Billing::STATUS_UNPAID,
            ]);

            $registration->markCompleted();

            $this->writeMedicalLog('Pendaftaran kunjungan dan tagihan berhasil dibuat.', [
                'visit_id' => $visit->id,
                'queue_code' => $queueCode,
                'total_billing' => $breakdown['total'],
            ]);

            return $visit->load(['patient', 'doctor', 'poli', 'schedule', 'billing']);
        });
    }

    public function updateVisitStatus(Visit $visit, string $status, ?string $diagnosis = null): Visit
    {
        $visit->update([
            'status' => $status,
            'diagnosis' => $diagnosis !== null ? trim($diagnosis) : $visit->diagnosis,
        ]);

        $this->writeMedicalLog('Status kunjungan diperbarui.', [
            'visit_id' => $visit->id,
            'status' => $status,
        ]);

        return $visit->fresh();
    }

    /**
     * Menghasilkan ringkasan papan antrean poliklinik untuk tanggal tertentu (default hari ini).
     *
     * @return VisitQueueSummary[]
     */
    public function getQueueBoard(?string $date = null, ?int $poliId = null): array
    {
        $targetDate = $date ?? date('Y-m-d');
        $polis = Poli::query()
            ->when($poliId, fn ($q) => $q->where('id', $poliId))
            ->orderBy('name')
            ->get();

        $summaries = [];

        foreach ($polis as $poli) {
            $visits = Visit::where('poli_id', $poli->id)
                ->whereDate('visit_date', $targetDate)
                ->where('status', '!=', Visit::STATUS_CANCELLED)
                ->orderBy('queue_number')
                ->get();

            $currentVisit = $visits->firstWhere('status', Visit::STATUS_EXAMINED)
                ?? $visits->firstWhere('status', Visit::STATUS_WAITING);

            $waitingCount = $visits->where('status', Visit::STATUS_WAITING)->count();
            $completedCount = $visits->where('status', Visit::STATUS_DONE)->count();

          $summaries[] = new VisitQueueSummary(
                $poli->id,
                $poli->code ?? '-',
                $poli->name ?? 'Tanpa Nama',
                $currentVisit?->queue_code,
                $currentVisit?->queue_number,
                $waitingCount,
                $completedCount
            );
        }

        return $summaries;
    }

    public static function generateQueueCode(string $poliCode, string $visitDate, int $queueNumber): string
    {
        $dateSlug = date('Ymd', strtotime($visitDate));

        return sprintf('%s-%s-%03d', strtoupper($poliCode), $dateSlug, $queueNumber);
    }
}
