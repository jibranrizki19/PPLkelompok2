<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table): void {
            $table->string('pengarang', 150)->nullable();
            $table->string('kondisi', 15)->nullable();
            $table->text('deskripsi_kondisi')->nullable();
            $table->string('foto_path')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('books', function (Blueprint $table): void {
            $table->dropColumn(['pengarang', 'kondisi', 'deskripsi_kondisi', 'foto_path']);
        });
    }
};
