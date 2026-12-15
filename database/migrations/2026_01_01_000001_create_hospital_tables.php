<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            $table->string('nik', 20)->unique();
            $table->string('name');
            $table->enum('gender', ['L', 'P']);
            $table->date('birth_date');
            $table->string('phone', 20);
            $table->text('address');
            $table->timestamps();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('patient_id')
                ->nullable()
                ->after('role')
                ->constrained('patients')
                ->nullOnDelete();
        });

        Schema::create('polis', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->string('name')->unique();
            $table->string('location_room', 100)->nullable();
            $table->text('description')->nullable();
            $table->decimal('base_fee', 12, 2)->default(100000);
            $table->timestamps();
        });

        Schema::create('doctors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('poli_id')
                ->constrained('polis')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->string('name');
            $table->string('specialization');
            $table->enum('staff_type', ['specialist', 'general'])->default('specialist');
            $table->decimal('consultation_fee', 12, 2)->default(50000);
            $table->string('phone', 20);
            $table->string('sip', 50)->unique();
            $table->timestamps();
        });

        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('doctor_id')
                ->constrained('doctors')
                ->cascadeOnDelete();
            $table->string('day', 20);
            $table->time('start_time');
            $table->time('end_time');
            $table->unsignedInteger('quota')->default(20);
            $table->timestamps();
        });

        Schema::create('visits', function (Blueprint $table) {
            $table->id();
            $table->string('queue_code', 30)->unique();
            $table->foreignId('patient_id')->constrained('patients')->restrictOnDelete();
            $table->foreignId('doctor_id')->constrained('doctors')->restrictOnDelete();
            $table->foreignId('poli_id')->constrained('polis')->restrictOnDelete();
            $table->foreignId('schedule_id')->constrained('schedules')->restrictOnDelete();
            $table->date('visit_date');
            $table->unsignedInteger('queue_number');
            $table->text('complaint');
            $table->text('diagnosis')->nullable();
            $table->enum('status', ['Menunggu', 'Diperiksa', 'Selesai', 'Dibatalkan'])->default('Menunggu');
            $table->timestamps();

            $table->unique(['schedule_id', 'visit_date', 'queue_number']);
        });

        Schema::create('billings', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number', 30)->unique();
            $table->foreignId('visit_id')->unique()->constrained('visits')->cascadeOnDelete();
            $table->decimal('consultation_fee', 12, 2)->default(150000);
            $table->decimal('admin_fee', 12, 2)->default(15000);
            $table->decimal('amount', 12, 2)->default(165000);
            $table->string('payment_method', 30)->nullable();
            $table->enum('status', ['Belum Dibayar', 'Lunas'])->default('Belum Dibayar');
            $table->timestamp('paid_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('patient_id');
        });

        foreach (['billings', 'visits', 'schedules', 'doctors', 'polis', 'patients'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
