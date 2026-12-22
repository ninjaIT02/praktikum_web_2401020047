<?php

namespace App\Helpers;

use App\Models\Permintaan;

class KodeHelper
{
    /**
     * Menghasilkan kode permintaan baru yang unik dengan format KS01, KS02, dst.
     */
    public static function generatePermintaanKode(): string
    {
        $maxNumber = 0;

        $existingCodes = Permintaan::query()
            ->where('kode', 'like', 'KS%')
            ->pluck('kode');

        foreach ($existingCodes as $code) {
            if (preg_match('/^KS(\d+)$/', $code, $matches)) {
                $num = (int) $matches[1];
                if ($num > $maxNumber) {
                    $maxNumber = $num;
                }
            }
        }

        $nextNumber = $maxNumber + 1;
        do {
            $kode = 'KS' . str_pad((string) $nextNumber, 2, '0', STR_PAD_LEFT);
            $nextNumber++;
        } while (Permintaan::query()->where('kode', $kode)->exists());

        return $kode;
    }
}
