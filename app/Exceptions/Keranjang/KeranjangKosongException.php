<?php

namespace App\Exceptions\Keranjang;

use RuntimeException;

class KeranjangKosongException extends RuntimeException
{
    public function __construct(string $message = 'Keranjang kosong. Tambahkan item terlebih dahulu.')
    {
        parent::__construct($message);
    }
}

