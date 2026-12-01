<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('queues', function (Blueprint $table) {
            $table->id();
            $table->foreignId('screening_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('number');
            $table->string('status')->default('Menunggu');
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('queues'); }
};
