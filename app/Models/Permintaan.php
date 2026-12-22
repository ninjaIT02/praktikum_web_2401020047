<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Permintaan extends Model
{
    public const STATUS_MENUNGGU = 'menunggu';
    public const STATUS_DISETUJUI = 'disetujui';
    public const STATUS_DITOLAK = 'ditolak';

    protected $fillable = [
        'kode',
        'user_id',
        'jadwal_id',
        'catatan',
        'status',
        'catatan_admin',
    ];

    /**
     * Relasi many-to-one: setiap permintaan dimiliki oleh satu user pemohon.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi many-to-one: setiap permintaan merujuk pada satu jadwal konsultasi.
     */
    public function jadwal(): BelongsTo
    {
        return $this->belongsTo(Jadwal::class);
    }

    /**
     * Cek apakah permintaan masih berstatus menunggu.
     */
    public function isMenunggu(): bool
    {
        return $this->status === self::STATUS_MENUNGGU;
    }
}
