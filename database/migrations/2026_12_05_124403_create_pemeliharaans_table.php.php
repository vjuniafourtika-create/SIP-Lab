<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pemeliharaans', function (Blueprint $table) {
            $table->id();

            // Relasi dengan komputer
            $table->foreignId('komputer_id')
                ->constrained('komputers')
                ->restrictOnDelete();

            // Relasi dengan laporan kerusakan (opsional)
            $table->foreignId('laporan_kerusakan_id')
                ->nullable()
                ->constrained('laporan_kerusakans')
                ->nullOnDelete();

            $table->date('tanggal_pemeliharaan');

            $table->enum('jenis_pemeliharaan', [
                'perawatan',
                'perbaikan'
            ]);

            $table->text('deskripsi_tindakan');
            $table->string('nama_petugas');

            $table->decimal('biaya', 12, 2)->default(0);

            $table->enum('hasil', [
                'selesai',
                'belum_selesai'
            ])->default('belum_selesai');

            $table->text('catatan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pemeliharaans');
    }
};
