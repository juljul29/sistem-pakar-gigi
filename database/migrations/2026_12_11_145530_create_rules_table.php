<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rules', function (Blueprint $table) {
            $table->id();
            $table->string('kode_rule', 10)->unique();
            $table->string('tipe_hasil', 20); // fakta | keputusan
            $table->string('kode_fakta_hasil', 30)->nullable();
            $table->string('keputusan', 30)->nullable(); // penambalan | pencabutan
            $table->unsignedInteger('prioritas')->default(0);
            $table->text('penjelasan');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rules');
    }
};
