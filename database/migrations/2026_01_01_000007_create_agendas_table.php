<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('agendas', function (Blueprint $table): void {
            $table->id();
            $table->string('judul', 200);
            $table->text('deskripsi')->nullable();
            $table->date('tanggal_mulai')->index();
            $table->date('tanggal_selesai')->nullable();
            $table->string('waktu_mulai', 10)->default('08:00');
            $table->string('waktu_selesai', 10)->nullable();
            $table->string('lokasi', 180);
            $table->string('banjar', 80)->nullable();
            $table->string('penyelenggara', 120)->default('Pemerintah Desa Batuagung');
            $table->enum('status', ['terjadwal', 'berlangsung', 'selesai', 'dibatalkan'])->default('terjadwal');
            $table->foreignId('author_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agendas');
    }
};
