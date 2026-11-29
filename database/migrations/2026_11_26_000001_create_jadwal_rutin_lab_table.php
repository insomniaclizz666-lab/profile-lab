<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_rutin_lab', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ruang_lab_id')->nullable()->constrained('ruang_lab')->cascadeOnDelete();
            $table->string('nama_jadwal');
            $table->string('hari', 20); // Senin, Selasa, Rabu, Kamis, Jumat, Sabtu
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->string('penanggung_jawab')->nullable();
            $table->string('keterangan')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['ruang_lab_id', 'hari', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_rutin_lab');
    }
};
