<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('fasilitas', function (Blueprint $table) {
            if (!Schema::hasColumn('fasilitas', 'bisa_dipinjam')) {
                $table->boolean('bisa_dipinjam')->default(true)->after('status_ketersediaan');
            }
        });
    }

    public function down(): void
    {
        Schema::table('fasilitas', function (Blueprint $table) {
            if (Schema::hasColumn('fasilitas', 'bisa_dipinjam')) {
                $table->dropColumn('bisa_dipinjam');
            }
        });
    }
};
