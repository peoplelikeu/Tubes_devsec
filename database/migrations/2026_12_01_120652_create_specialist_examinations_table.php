
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Lewati jika tabel sudah tersedia di database.
        if (Schema::hasTable('specialist_examinations')) {
            return;
        }

        Schema::create('specialist_examinations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('examination_id')
                ->constrained('examinations')
                ->cascadeOnDelete();

            $table->foreignId('specialist_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->text('examination_notes')->nullable();
            $table->text('diagnosis')->nullable();
            $table->text('treatment')->nullable();
            $table->text('result')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        // Sengaja tidak menghapus tabel agar data pemeriksaan
        // yang sudah ada tidak terhapus saat rollback.
    }
};
