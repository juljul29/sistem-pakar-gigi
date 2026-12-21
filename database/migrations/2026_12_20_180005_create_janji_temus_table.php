<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('janji_temus', function (Blueprint $table) {
            $table->id();
            $table->foreignId('konsultasi_id')->constrained()->restrictOnDelete();
            $table->date('tanggal');
            $table->time('jam_mulai');
            $table->string('status', 30)->default('menunggu_konfirmasi')->index();
            $table->string('alergi_obat')->nullable();
            $table->string('penyakit_penyerta')->nullable();
            $table->string('lokasi_gigi', 100)->nullable();
            $table->text('catatan_klinik')->nullable();
            $table->timestamp('dikonfirmasi_at')->nullable();
            $table->timestamps();
            $table->index(['tanggal', 'status']);
            $table->index(['tanggal', 'jam_mulai']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('janji_temus');
    }
};
