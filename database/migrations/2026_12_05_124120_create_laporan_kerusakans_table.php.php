<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laporan_kerusakans', function (Blueprint $table) {
            $table->id();

            // Relasi laporan dengan komputer
            $table->foreignId('komputer_id')
                ->constrained('komputers')
                ->restrictOnDelete();

            $table->string('nama_pelapor');
            $table->string('kontak_pelapor')->nullable();

            $table->date('tanggal_lapor');
            $table->text('deskripsi_kerusakan');

            $table->enum('tingkat_kerusakan', [
                'ringan',
                'sedang',
                'berat'
            ])->default('ringan');

            $table->enum('status', [
                'menunggu',
                'diproses',
                'selesai',
                'ditolak'
            ])->default('menunggu');

            $table->text('catatan_petugas')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporan_kerusakans');
    }
};
