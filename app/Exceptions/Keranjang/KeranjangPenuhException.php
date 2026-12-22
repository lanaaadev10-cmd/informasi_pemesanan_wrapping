<?php

namespace App\Exceptions\Keranjang;

use RuntimeException;

class KeranjangPenuhException extends RuntimeException
{
    public function __construct(int $maxItems = 3)
    {
        parent::__construct("Maksimal hanya {$maxItems} paket dalam keranjang.");
    }
}

