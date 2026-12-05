<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ruangan extends Model
{
    protected $fillable = [
        'kode_ruangan',
        'nama_ruangan',
        'lokasi',
        'kapasitas',
        'keterangan',
        'status',
    ];

    public function komputers(): HasMany
    {
        return $this->hasMany(Komputer::class);
    }
}
