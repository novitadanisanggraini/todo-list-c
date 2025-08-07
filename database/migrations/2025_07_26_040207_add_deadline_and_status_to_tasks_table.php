<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menjalankan perubahan pada database.
     */
    public function up(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->date('deadline')->nullable(); // Tambah kolom deadline
            $table->enum('status', ['penting sekali', 'menengah', 'tidak harus'])->default('menengah'); // Tambah status
        });
    }

    /**
     * Mengembalikan perubahan (rollback).
     */
    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropColumn(['deadline', 'status']); // Hapus kolom kalau di-rollback
        });
    }
};
