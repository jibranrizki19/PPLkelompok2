<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ktm_verifications', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained();
            $table->string('nim', 30);
            $table->string('foto_path');
            $table->string('status', 15)->default('menunggu')->index();
            $table->text('alasan_penolakan')->nullable();
            $table->foreignId('diperiksa_oleh')->nullable()->constrained('users');
            $table->timestamp('diperiksa_pada')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ktm_verifications');
    }
};
