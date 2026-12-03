<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profil_desas', function (Blueprint $table): void {
            $table->id();
            $table->string('nama_desa', 120);
            $table->string('kecamatan', 100);
            $table->string('kabupaten', 100);
            $table->string('provinsi', 100)->default('Bali');
            $table->string('kode_pos', 10)->nullable();
            $table->string('kode_desa', 30)->nullable();
            $table->text('alamat_kantor');
            $table->string('telepon', 30)->nullable();
            $table->string('email', 120)->nullable();
            $table->string('website', 150)->nullable();
            $table->string('nama_kepala_desa', 150);
            $table->string('jabatan_kepala_desa', 100)->default('Perbekel Desa Batuagung');
            $table->string('nip_kepala_desa', 40)->nullable();
            $table->text('visi')->nullable();
            $table->text('misi')->nullable();
            $table->decimal('latitude', 10, 7)->default(-8.3292000);
            $table->decimal('longitude', 10, 7)->default(114.6355000);
            $table->string('logo_path')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profil_desas');
    }
};
