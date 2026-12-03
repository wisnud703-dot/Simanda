<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jenis_surats', function (Blueprint $table): void {
            $table->id();
            $table->string('kode_surat', 20)->unique();
            $table->string('nama_surat', 150);
            $table->string('kode_klasifikasi', 20)->default('470');
            $table->text('deskripsi')->nullable();
            $table->json('syarat_dokumen')->nullable();
            $table->text('template_pembuka')->nullable();
            $table->text('template_penutup')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jenis_surats');
    }
};
