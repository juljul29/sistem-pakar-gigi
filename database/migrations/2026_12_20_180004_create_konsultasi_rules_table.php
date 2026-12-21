<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('konsultasi_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('konsultasi_id')->constrained()->cascadeOnDelete();
            $table->foreignId('rule_id')->constrained()->restrictOnDelete();
            $table->unsignedInteger('urutan_terpicu');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('konsultasi_rules');
    }
};
