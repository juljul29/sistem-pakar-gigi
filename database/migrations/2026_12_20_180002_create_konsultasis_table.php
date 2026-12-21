<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('konsultasis', function (Blueprint $table) {
            $table->id();
            $table->string('kode_registrasi', 24)->unique();
            $table->string('nama', 100);
            $table->string('no_hp', 20)->index();
            $table->text('alamat');
            $table->string('hasil', 30)->index(); // penambalan | pencabutan | perlu_pemeriksaan
            $table->string('tingkat_urgensi', 20); // merah | kuning | hijau
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('konsultasis');
    }
};
