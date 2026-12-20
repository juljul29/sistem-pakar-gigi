<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('rules', function (Blueprint $table) {
        $table->id();
        $table->string('kode_rule');     // Contoh: R01
        $table->string('gejala_id');     // Nyambung ke kode gejala (G01)
        $table->string('hasil_keputusan'); // Isinya: "Penambalan" atau "Pencabutan"
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rules');
    }
};
