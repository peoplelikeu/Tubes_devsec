<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Lewati jika tabel sudah tersedia di database.
        if (Schema::hasTable('examinations')) {
            return;
        }

        Schema::create('examinations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('screening_id')
                ->constrained('screenings')
                ->cascadeOnDelete();

            $table->foreignId('doctor_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('specialist_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->text('examination_notes')->nullable();
            $table->text('diagnosis')->nullable();
            $table->text('treatment')->nullable();

            $table->enum('result', ['Selesai', 'Dirujuk'])
                ->default('Selesai');

            $table->text('referral_notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        // Sengaja tidak menghapus tabel agar data pemeriksaan
        // yang sudah ada tidak terhapus saat rollback.
    }
};
