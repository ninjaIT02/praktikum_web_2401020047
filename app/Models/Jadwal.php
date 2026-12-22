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
     * Daftar permintaan konsultasi pada jadwal ini.
     */
    public function permintaans(): HasMany
    {
        return $this->hasMany(Permintaan::class);
    }
}
