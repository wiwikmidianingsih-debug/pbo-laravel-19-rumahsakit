<?php

namespace Database\Seeders;

use App\Models\Billing;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Poli;
use App\Models\Schedule;
use App\Models\User;
use App\Models\Visit;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $patient1 = Patient::firstOrCreate(
            ['nik' => '1871010101000001'],
            [
                'name' => 'Ahmad Fauzi',
                'gender' => 'L',
                'birth_date' => '1999-04-12',
                'phone' => '081234567890',
                'address' => 'Jl. Raden Intan No. 25, Bandar Lampung',
            ]
        );

        $patient2 = Patient::firstOrCreate(
            ['nik' => '1871020202980002'],
            [
                'name' => 'Siti Aminah',
                'gender' => 'P',
                'birth_date' => '1998-09-21',
                'phone' => '081345678901',
                'address' => 'Jl. ZA Pagar Alam No. 88, Bandar Lampung',
            ]
        );

        $patient3 = Patient::firstOrCreate(
            ['nik' => '1871031507950003'],
            [
                'name' => 'Budi Santoso',
                'gender' => 'L',
                'birth_date' => '1995-07-15',
                'phone' => '081567890123',
                'address' => 'Jl. Teuku Umar No. 14, Kedaton',
            ]
        );

        $patient4 = Patient::firstOrCreate(
            ['nik' => '1871042011010004'],
            [
                'name' => 'Rina Kartika',
                'gender' => 'P',
                'birth_date' => '2001-11-20',
                'phone' => '081789012345',
                'address' => 'Jl. Antasari No. 41, Sukabumi',
            ]
        );

        $patient5 = Patient::firstOrCreate(
            ['nik' => '1871050803880005'],
            [
                'name' => 'Dedi Kurniawan',
                'gender' => 'L',
                'birth_date' => '1988-03-08',
                'phone' => '081998877665',
                'address' => 'Jl. Diponegoro No. 19, Teluk Betung',
            ]
        );

        User::firstOrCreate(
            ['email' => 'admin@rumahsakit.test'],
            [
                'name' => 'Administrator RS',
                'password' => Hash::make('AdminRS2026'),
                'role' => 'admin',
            ]
        );

        User::firstOrCreate(
            ['email' => 'pasien@rumahsakit.test'],
            [
                'name' => $patient1->name,
                'password' => Hash::make('123456'),
                'role' => 'pasien',
                'patient_id' => $patient1->id,
            ]
        );

        User::firstOrCreate(
            ['email' => 'siti@rumahsakit.test'],
            [
                'name' => $patient2->name,
                'password' => Hash::make('123456'),
                'role' => 'pasien',
                'patient_id' => $patient2->id,
            ]
        );

        $polisData = [
            [
                'code' => 'UMU',
                'name' => 'Poli Umum',
                'location_room' => 'Gedung A Lt. 1 - Ruang 101',
                'description' => 'Pelayanan konsultasi kesehatan primer, pemeriksaan fisik umum, cek tekanan darah, dan surat keterangan sehat.',
                'base_fee' => 75000,
            ],
            [
                'code' => 'ANA',
                'name' => 'Poli Anak',
                'location_room' => 'Gedung A Lt. 1 - Ruang 103',
                'description' => 'Layanan kesehatan bayi dan anak, imunisasi dasar maupun lanjutan, serta pemantauan tumbuh kembang.',
                'base_fee' => 110000,
            ],
            [
                'code' => 'DLM',
                'name' => 'Poli Penyakit Dalam',
                'location_room' => 'Gedung A Lt. 2 - Ruang 201',
                'description' => 'Penanganan hipertensi, diabetes melitus, gangguan lambung, infeksi tropis, dan penyakit metabolik.',
                'base_fee' => 130000,
            ],
            [
                'code' => 'KDG',
                'name' => 'Poli Kebidanan & Kandungan',
                'location_room' => 'Gedung B Lt. 1 - Ruang 105',
                'description' => 'Pemeriksaan kehamilan (ANC), layanan USG, konsultasi kesehatan reproduksi, dan pascapersalinan.',
                'base_fee' => 135000,
            ],
            [
                'code' => 'BED',
                'name' => 'Poli Bedah Umum',
                'location_room' => 'Gedung B Lt. 1 - Ruang 107',
                'description' => 'Konsultasi tindakan bedah umum, perawatan luka pascaoperasi, dan tindakan bedah minor.',
                'base_fee' => 140000,
            ],
            [
                'code' => 'MAT',
                'name' => 'Poli Mata',
                'location_room' => 'Gedung A Lt. 2 - Ruang 204',
                'description' => 'Pemeriksaan tajam penglihatan, skrining katarak, glaukoma, serta penanganan iritasi dan infeksi mata.',
                'base_fee' => 120000,
            ],
            [
                'code' => 'THT',
                'name' => 'Poli THT-KL',
                'location_room' => 'Gedung A Lt. 2 - Ruang 206',
                'description' => 'Pelayanan keluhan telinga, hidung, tenggorokan, sinusitis, amandel, dan gangguan pendengaran.',
                'base_fee' => 120000,
            ],
            [
                'code' => 'GIG',
                'name' => 'Poli Gigi & Mulut',
                'location_room' => 'Gedung A Lt. 1 - Ruang 104',
                'description' => 'Pembersihan karang gigi (scaling), penambalan gigi, pencabutan, dan konsultasi kesehatan mulut.',
                'base_fee' => 100000,
            ],
            [
                'code' => 'JAN',
                'name' => 'Poli Jantung & Pembuluh Darah',
                'location_room' => 'Gedung B Lt. 2 - Ruang 202',
                'description' => 'Pemeriksaan kardiovaskular, rekam jantung (EKG), konsultasi aritmia, dan kontrol penyakit jantung.',
                'base_fee' => 150000,
            ],
            [
                'code' => 'SAR',
                'name' => 'Poli Saraf (Neurologi)',
                'location_room' => 'Gedung B Lt. 2 - Ruang 205',
                'description' => 'Penanganan nyeri kepala kronis, vertigo, saraf terjepit, epilepsi, serta pemulihan pascastroke.',
                'base_fee' => 140000,
            ],
        ];

        $polis = [];
        foreach ($polisData as $poliItem) {
            $polis[$poliItem['code']] = Poli::updateOrCreate(
                ['code' => $poliItem['code']],
                $poliItem
            );
        }

        $doctorsData = [
            ['sip' => 'SIP-440/001/2026', 'poli' => 'UMU', 'name' => 'dr. Andi Pratama', 'specialization' => 'Dokter Umum', 'staff_type' => 'general', 'consultation_fee' => 50000, 'phone' => '081234567891'],
            ['sip' => 'SIP-440/002/2026', 'poli' => 'UMU', 'name' => 'dr. Clara Wijaya', 'specialization' => 'Dokter Umum', 'staff_type' => 'general', 'consultation_fee' => 50000, 'phone' => '081234567896'],
            ['sip' => 'SIP-440/003/2026', 'poli' => 'ANA', 'name' => 'dr. Nadia Kusuma, Sp.A', 'specialization' => 'Spesialis Anak', 'staff_type' => 'specialist', 'consultation_fee' => 90000, 'phone' => '081234567892'],
            ['sip' => 'SIP-440/004/2026', 'poli' => 'DLM', 'name' => 'dr. Hendra Wijaya, Sp.PD', 'specialization' => 'Spesialis Penyakit Dalam', 'staff_type' => 'specialist', 'consultation_fee' => 100000, 'phone' => '081234567893'],
            ['sip' => 'SIP-440/005/2026', 'poli' => 'KDG', 'name' => 'dr. Fitri Handayani, Sp.OG', 'specialization' => 'Spesialis Kebidanan & Kandungan', 'staff_type' => 'specialist', 'consultation_fee' => 110000, 'phone' => '081234567897'],
            ['sip' => 'SIP-440/006/2026', 'poli' => 'BED', 'name' => 'dr. Bagus Setiawan, Sp.B', 'specialization' => 'Spesialis Bedah Umum', 'staff_type' => 'specialist', 'consultation_fee' => 115000, 'phone' => '081234567898'],
            ['sip' => 'SIP-440/007/2026', 'poli' => 'MAT', 'name' => 'dr. Karina Putri, Sp.M', 'specialization' => 'Spesialis Mata', 'staff_type' => 'specialist', 'consultation_fee' => 95000, 'phone' => '081234567899'],
            ['sip' => 'SIP-440/008/2026', 'poli' => 'THT', 'name' => 'dr. Yoga Perdana, Sp.THT-KL', 'specialization' => 'Spesialis THT-KL', 'staff_type' => 'specialist', 'consultation_fee' => 95000, 'phone' => '081234567800'],
            ['sip' => 'SIP-440/009/2026', 'poli' => 'GIG', 'name' => 'drg. Maya Sari', 'specialization' => 'Dokter Gigi', 'staff_type' => 'general', 'consultation_fee' => 75000, 'phone' => '081234567894'],
            ['sip' => 'SIP-440/010/2026', 'poli' => 'GIG', 'name' => 'drg. Riko Saputra, Sp.KG', 'specialization' => 'Spesialis Konservasi Gigi', 'staff_type' => 'specialist', 'consultation_fee' => 95000, 'phone' => '081234567801'],
            ['sip' => 'SIP-440/011/2026', 'poli' => 'JAN', 'name' => 'dr. Reza Mahendra, Sp.JP', 'specialization' => 'Spesialis Jantung & Pembuluh Darah', 'staff_type' => 'specialist', 'consultation_fee' => 125000, 'phone' => '081234567895'],
            ['sip' => 'SIP-440/012/2026', 'poli' => 'SAR', 'name' => 'dr. Dian Pramudita, Sp.N', 'specialization' => 'Spesialis Saraf (Neurologi)', 'staff_type' => 'specialist', 'consultation_fee' => 110000, 'phone' => '081234567802'],
        ];

        $doctors = [];
        foreach ($doctorsData as $docItem) {
            $doctors[$docItem['sip']] = Doctor::updateOrCreate(
                ['sip' => $docItem['sip']],
                [
                    'poli_id' => $polis[$docItem['poli']]->id,
                    'name' => $docItem['name'],
                    'specialization' => $docItem['specialization'],
                    'staff_type' => $docItem['staff_type'],
                    'consultation_fee' => $docItem['consultation_fee'],
                    'phone' => $docItem['phone'],
                ]
            );
        }

        $today = date('Y-m-d');
        $todayDay = Schedule::dayNameFromDate($today);
        if ($todayDay === 'Minggu') {
            $todayDay = 'Senin';
        }

        $doc1 = $doctors['SIP-440/001/2026'];
        $doc2 = $doctors['SIP-440/003/2026'];
        $doc3 = $doctors['SIP-440/004/2026'];

        $schToday1 = Schedule::firstOrCreate(
            ['doctor_id' => $doc1->id, 'day' => $todayDay, 'start_time' => '08:00:00'],
            ['end_time' => '12:00:00', 'quota' => 25]
        );

        $schToday2 = Schedule::firstOrCreate(
            ['doctor_id' => $doc2->id, 'day' => $todayDay, 'start_time' => '09:00:00'],
            ['end_time' => '13:00:00', 'quota' => 15]
        );

        $schToday3 = Schedule::firstOrCreate(
            ['doctor_id' => $doc3->id, 'day' => $todayDay, 'start_time' => '13:00:00'],
            ['end_time' => '16:30:00', 'quota' => 15]
        );

        $extraSchedules = [
            ['SIP-440/002/2026', 'Selasa', '08:00:00', '12:00:00', 25],
            ['SIP-440/002/2026', 'Jumat', '13:00:00', '16:30:00', 20],
            ['SIP-440/001/2026', 'Kamis', '08:00:00', '12:00:00', 25],
            ['SIP-440/003/2026', 'Jumat', '09:00:00', '11:30:00', 15],
            ['SIP-440/004/2026', 'Rabu', '13:00:00', '16:00:00', 15],
            ['SIP-440/005/2026', 'Senin', '09:00:00', '13:00:00', 15],
            ['SIP-440/005/2026', 'Kamis', '09:00:00', '13:00:00', 15],
            ['SIP-440/006/2026', 'Selasa', '10:00:00', '14:00:00', 12],
            ['SIP-440/007/2026', 'Rabu', '08:30:00', '12:30:00', 15],
            ['SIP-440/008/2026', 'Kamis', '10:00:00', '14:00:00', 15],
            ['SIP-440/009/2026', 'Selasa', '08:30:00', '12:30:00', 12],
            ['SIP-440/009/2026', 'Sabtu', '08:00:00', '12:00:00', 12],
            ['SIP-440/010/2026', 'Jumat', '13:30:00', '16:30:00', 10],
            ['SIP-440/011/2026', 'Rabu', '10:00:00', '14:00:00', 12],
            ['SIP-440/012/2026', 'Sabtu', '09:00:00', '13:00:00', 12],
        ];

        foreach ($extraSchedules as [$sip, $day, $start, $end, $quota]) {
            Schedule::firstOrCreate(
                ['doctor_id' => $doctors[$sip]->id, 'day' => $day, 'start_time' => $start],
                ['end_time' => $end, 'quota' => $quota]
            );
        }

        if (Visit::count() === 0) {
            $dateSlug = date('Ymd', strtotime($today));

            $v1 = Visit::create([
                'queue_code' => "UMU-{$dateSlug}-001",
                'patient_id' => $patient1->id,
                'doctor_id' => $doc1->id,
                'poli_id' => $polis['UMU']->id,
                'schedule_id' => $schToday1->id,
                'visit_date' => $today,
                'queue_number' => 1,
                'complaint' => 'Demam ringan dan sakit tenggorokan sejak 2 hari lalu.',
                'diagnosis' => 'Faringitis akut ringan, dianjurkan istirahat dan minum air hangat.',
                'status' => Visit::STATUS_DONE,
            ]);

            Billing::create([
                'invoice_number' => "INV-{$dateSlug}-001",
                'visit_id' => $v1->id,
                'consultation_fee' => 125000,
                'admin_fee' => 15000,
                'amount' => 140000,
                'payment_method' => 'QRIS',
                'status' => Billing::STATUS_PAID,
                'paid_at' => now(),
                'notes' => 'Pembayaran lunas di loket administrasi.',
            ]);

            $v2 = Visit::create([
                'queue_code' => "UMU-{$dateSlug}-002",
                'patient_id' => $patient2->id,
                'doctor_id' => $doc1->id,
                'poli_id' => $polis['UMU']->id,
                'schedule_id' => $schToday1->id,
                'visit_date' => $today,
                'queue_number' => 2,
                'complaint' => 'Kontrol tekanan darah rutin dan pusing ringan.',
                'status' => Visit::STATUS_EXAMINED,
            ]);

            Billing::create([
                'invoice_number' => "INV-{$dateSlug}-002",
                'visit_id' => $v2->id,
                'consultation_fee' => 125000,
                'admin_fee' => 15000,
                'amount' => 140000,
                'status' => Billing::STATUS_UNPAID,
            ]);

            $v3 = Visit::create([
                'queue_code' => "ANA-{$dateSlug}-001",
                'patient_id' => $patient3->id,
                'doctor_id' => $doc2->id,
                'poli_id' => $polis['ANA']->id,
                'schedule_id' => $schToday2->id,
                'visit_date' => $today,
                'queue_number' => 1,
                'complaint' => 'Konsultasi jadwal imunisasi anak dan pemeriksaan berkala.',
                'status' => Visit::STATUS_WAITING,
            ]);

            Billing::create([
                'invoice_number' => "INV-{$dateSlug}-003",
                'visit_id' => $v3->id,
                'consultation_fee' => 225000,
                'admin_fee' => 15000,
                'amount' => 240000,
                'status' => Billing::STATUS_UNPAID,
            ]);

            $v4 = Visit::create([
                'queue_code' => "DLM-{$dateSlug}-001",
                'patient_id' => $patient4->id,
                'doctor_id' => $doc3->id,
                'poli_id' => $polis['DLM']->id,
                'schedule_id' => $schToday3->id,
                'visit_date' => $today,
                'queue_number' => 1,
                'complaint' => 'Nyeri ulu hati berulang setelah makan.',
                'status' => Visit::STATUS_WAITING,
            ]);

            Billing::create([
                'invoice_number' => "INV-{$dateSlug}-004",
                'visit_id' => $v4->id,
                'consultation_fee' => 255000,
                'admin_fee' => 15000,
                'amount' => 270000,
                'status' => Billing::STATUS_UNPAID,
            ]);
        }
    }
}
