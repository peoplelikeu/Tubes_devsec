<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('screenings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->text('main_complaint');
            $table->string('duration');
            $table->json('other_symptoms')->nullable();
            $table->text('summary');
            $table->string('priority');
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('screenings'); }
};
