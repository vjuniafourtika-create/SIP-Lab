<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pemeliharaan extends Model
{
    protected $fillable = [
        'komputer_id',
        'laporan_kerusakan_id',
        'tanggal_pemeliharaan',
        'jenis_pemeliharaan',
        'deskripsi_tindakan',
        'nama_petugas',
        'biaya',
        'hasil',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pemeliharaan' => 'date',
            'biaya' => 'decimal:2',
        ];
    }

    public function komputer(): BelongsTo
    {
        return $this->belongsTo(Komputer::class);
    }

    public function laporanKerusakan(): BelongsTo
    {
        return $this->belongsTo(LaporanKerusakan::class);
    }
}
