<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penduduks', function (Blueprint $table): void {
            $table->id();
            $table->string('nik', 16)->unique();
            $table->string('no_kk', 16)->index();
            $table->string('nama_lengkap', 150);
            $table->string('tempat_lahir', 100);
            $table->date('tanggal_lahir');
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->text('alamat');
            $table->string('banjar', 80)->index();
            $table->string('agama', 40)->default('Hindu');
            $table->string('pendidikan', 80)->nullable();
            $table->string('pekerjaan', 100)->nullable();
            $table->string('status_perkawinan', 40)->default('Belum Kawin');
            $table->enum('status_penduduk', ['tetap', 'pendatang', 'pindah', 'meninggal'])->default('tetap')->index();
            $table->string('no_hp', 20)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penduduks');
    }
};
