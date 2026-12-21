<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('konsultasi_gejala', function (Blueprint $table) {
            $table->foreignId('konsultasi_id')->constrained()->cascadeOnDelete();
            $table->foreignId('gejala_id')->constrained('gejalas')->restrictOnDelete();
            $table->primary(['konsultasi_id', 'gejala_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('konsultasi_gejala');
    }
};
