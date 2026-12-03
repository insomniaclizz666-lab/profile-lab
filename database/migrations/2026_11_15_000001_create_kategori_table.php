<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kategori', function (Blueprint $table) {
            $table->id();
            $table->string('tipe', 50); // fasilitas, event, berita, galeri
            $table->string('nama', 100);
            $table->string('slug', 120);
            $table->text('deskripsi')->nullable();
            $table->string('warna', 30)->nullable()->default('blue'); // blue, amber, emerald, purple, rose, cyan
            $table->integer('urutan')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kategori');
    }
};
