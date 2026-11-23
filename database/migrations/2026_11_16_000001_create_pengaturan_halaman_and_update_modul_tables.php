<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Buat tabel pengaturan_halaman (Banner Hero & CMS Publik)
        if (!Schema::hasTable('pengaturan_halaman')) {
            Schema::create('pengaturan_halaman', function (Blueprint $table) {
                $table->id();
                $table->string('page_key', 50)->unique(); // e.g. 'modul_praktikum_hero'
                $table->string('hero_image_path')->nullable();
                $table->string('hero_title');
                $table->text('hero_subtitle')->nullable();
                $table->string('hero_badge_text')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });

            // Seed default banner untuk modul_praktikum_hero
            DB::table('pengaturan_halaman')->insert([
                'page_key'        => 'modul_praktikum_hero',
                'hero_image_path' => 'https://images.unsplash.com/photo-1562774053-701939374585?auto=format&fit=crop&w=1920&q=80',
                'hero_title'      => 'Modul Praktikum & Panduan Riset Terpadu',
                'hero_subtitle'   => 'Eksplorasi silabus, materi ajar, dan petunjuk praktikum resmi Laboratorium Sistem Informasi UTM per mata kuliah.',
                'hero_badge_text' => '15+ Fasilitas & Praktikum Aktif',
                'is_active'       => true,
                'created_at'      => now(),
                'updated_at'      => now(),
            ]);
        }

        // 2. Tambah kolom ke mata_kuliah_praktikum jika belum ada
        Schema::table('mata_kuliah_praktikum', function (Blueprint $table) {
            if (!Schema::hasColumn('mata_kuliah_praktikum', 'slug')) {
                $table->string('slug')->nullable()->after('nama');
            }
            if (!Schema::hasColumn('mata_kuliah_praktikum', 'deskripsi')) {
                $table->text('deskripsi')->nullable()->after('dosen_pengampu');
            }
        });

        // 3. Tambah kolom ke modul_praktikum jika belum ada
        Schema::table('modul_praktikum', function (Blueprint $table) {
            if (!Schema::hasColumn('modul_praktikum', 'urutan')) {
                $table->integer('urutan')->default(1)->after('mata_kuliah_id');
            }
            if (!Schema::hasColumn('modul_praktikum', 'slug')) {
                $table->string('slug')->nullable()->after('judul');
            }
            if (!Schema::hasColumn('modul_praktikum', 'ringkasan')) {
                $table->text('ringkasan')->nullable()->after('versi');
            }
            if (!Schema::hasColumn('modul_praktikum', 'is_published')) {
                $table->boolean('is_published')->default(true)->after('file_path');
            }
            if (!Schema::hasColumn('modul_praktikum', 'total_views')) {
                $table->unsignedInteger('total_views')->default(0)->after('is_published');
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaturan_halaman');

        Schema::table('mata_kuliah_praktikum', function (Blueprint $table) {
            $table->dropColumn(['slug', 'deskripsi']);
        });

        Schema::table('modul_praktikum', function (Blueprint $table) {
            $table->dropColumn(['urutan', 'slug', 'ringkasan', 'is_published', 'total_views']);
        });
    }
};

