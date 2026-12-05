<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('komputers', function (Blueprint $table) {
            $table->id();

            $table->string('kode_komputer')->unique();
            $table->string('nama_komputer');

            $table->string('processor')->nullable();
            $table->string('ram')->nullable();
            $table->string('penyimpanan')->nullable();

            // Relasi komputer dengan ruangan
            $table->foreignId('ruangan_id')
                ->constrained('ruangans')
                ->restrictOnDelete();

            $table->enum('status', [
                'baik',
                'rusak',
                'dalam_perbaikan'
            ])->default('baik');

            $table->text('keterangan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('komputers');
    }
};
