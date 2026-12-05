<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LaporanKerusakan extends Model
{
    protected $fillable = [
        'komputer_id',
        'nama_pelapor',
        'kontak_pelapor',
        'tanggal_lapor',
        'deskripsi_kerusakan',
        'tingkat_kerusakan',
        'status',
        'catatan_petugas',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lapor' => 'date',
        ];
    }

    public function komputer()
    {
        return $this->belongsTo(Komputer::class);
    }

    public function pemeliharaans()
    {
        return $this->hasMany(Pemeliharaan::class);
    }
}
