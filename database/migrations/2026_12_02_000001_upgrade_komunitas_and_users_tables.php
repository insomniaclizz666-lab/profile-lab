<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('users', 'username')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('username', 50)->nullable()->unique()->after('name');
            });
        }

        if (Schema::hasColumn('users', 'email')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('email')->nullable()->change();
            });
        }

        if (!Schema::hasColumn('threads', 'image_path')) {
            Schema::table('threads', function (Blueprint $table) {
                $table->string('image_path')->nullable()->after('body');
            });
        }

        if (!Schema::hasTable('thread_comments')) {
            Schema::create('thread_comments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('thread_id')->constrained('threads')->cascadeOnDelete();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('parent_id')->nullable()->constrained('thread_comments')->cascadeOnDelete();
                $table->string('author_nama');
                $table->string('author_role')->default('Mahasiswa');
                $table->text('body');
                $table->timestamps();
                $table->softDeletes();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('thread_comments');

        if (Schema::hasColumn('threads', 'image_path')) {
            Schema::table('threads', function (Blueprint $table) {
                $table->dropColumn('image_path');
            });
        }

        if (Schema::hasColumn('users', 'username')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropUnique(['username']);
                $table->dropColumn('username');
            });
        }
    }
};
