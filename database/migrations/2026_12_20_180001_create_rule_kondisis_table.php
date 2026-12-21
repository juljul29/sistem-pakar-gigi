<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rule_kondisis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rule_id')->constrained()->cascadeOnDelete();
            $table->string('tipe', 20); // gejala | fakta
            $table->foreignId('gejala_id')->nullable()->constrained('gejalas')->cascadeOnDelete();
            $table->string('kode_fakta', 30)->nullable();
            $table->timestamps();
            $table->unique(['rule_id', 'tipe', 'gejala_id', 'kode_fakta']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rule_kondisis');
    }
};
