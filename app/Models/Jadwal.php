<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Jadwal extends Model
{
    protected $fillable = [
        'kode',
        'nama',
    ];

    /**
     * Relasi one-to-many: satu jadwal dapat dipilih oleh banyak permintaan konsultasi.
     */
    public function permintaans(): HasMany
    {
        return $this->hasMany(Permintaan::class);
    }
}
