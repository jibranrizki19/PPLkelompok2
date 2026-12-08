<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table): void {
            $table->id();
            $table->string('jenis', 10);
            $table->foreignId('book_id')->constrained();
            $table->foreignId('pemohon_id')->constrained('users');
            $table->foreignId('pemilik_id')->constrained('users');
            $table->string('status', 15)->default('menunggu');
            $table->timestamp('disetujui_pada')->nullable();
            $table->timestamps();
            $table->unique(['book_id', 'pemohon_id', 'jenis']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
