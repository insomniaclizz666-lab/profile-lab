<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tabel Khusus Peminjaman Laboratorium
        Schema::create('peminjaman_laboratorium', function (Blueprint $table) {
            $table->id();
            $table->string('kode_booking', 30)->unique();
            $table->foreignId('ruang_lab_id')->constrained('ruang_lab')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            
            $table->string('nama_peminjam');
            $table->string('nim_nip', 50);
            $table->string('email');
            $table->string('no_whatsapp', 30);
            $table->string('prodi', 100)->default('Sistem Informasi');
            $table->string('organisasi_kegiatan')->nullable();
            $table->integer('estimasi_peserta')->default(1);
            
            $table->date('tanggal_peminjaman');
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->string('sesi_label', 100)->nullable(); // e.g. Sesi 1 (08:00 - 10:30 WIB)
            
            $table->text('keperluan');
            $table->string('file_surat_path')->nullable();
            
            // Status: Pending, Approved, Rejected, Completed, Cancelled
            $table->string('status', 30)->default('Pending');
            $table->text('catatan_admin')->nullable();
            
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            
            $table->timestamps();

            // Index performa untuk query kalender ketersediaan real-time
            $table->index(['ruang_lab_id', 'tanggal_peminjaman', 'status'], 'idx_peminjaman_lab_lookup');
        });

        // 2. Tabel Blackout Dates (Hari Libur, UTS/UAS, & Maintenance Lab)
        Schema::create('lab_blackout_dates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ruang_lab_id')->nullable()->constrained('ruang_lab')->cascadeOnDelete(); // null = berlaku untuk semua lab
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->time('jam_mulai')->nullable(); // null = full day
            $table->time('jam_selesai')->nullable();
            $table->string('keterangan');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['ruang_lab_id', 'tanggal_mulai', 'tanggal_selesai'], 'idx_blackout_dates_lookup');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lab_blackout_dates');
        Schema::dropIfExists('peminjaman_laboratorium');
    }
};

