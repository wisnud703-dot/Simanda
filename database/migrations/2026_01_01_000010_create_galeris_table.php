<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('galeris', function (Blueprint $table): void {
            $table->id();
            $table->string('judul', 180);
            $table->string('kategori', 60)->default('Kegiatan Desa')->index();
            $table->text('keterangan')->nullable();
            $table->string('gambar');
            $table->boolean('is_featured')->default(true);
            $table->date('tanggal_kegiatan')->nullable();
            $table->foreignId('author_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('galeris');
    }
};
