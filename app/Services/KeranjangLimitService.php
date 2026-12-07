<?php

namespace App\Services;
23
o
class KeranjangLimitService
{
    private const BATAS_MAKSIMAL = 3;

    public function bolehMenambah(
        int $jumlahPaketUnik,
        bool $paketSudahAda,
        ?int $batasMaksimal = null
    ): bool {
        $batas = $batasMaksimal ?? self::BATAS_MAKSIMAL;

        if ($paketSudahAda) {
            return true;
        }

        return $jumlahPaketUnik < $batas;
    }
}
