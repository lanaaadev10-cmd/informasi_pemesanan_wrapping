<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailKeranjang extends Model
{
    protected $table = 'detail_keranjangs';
    protected $primaryKey = 'id_detail';

    protected $fillable = [
        'id_keranjang',
        'id_paket',
        'jumlah',
        'catatan_custom',
        'harga_satuan',
        'subtotal',
    ];

    protected $casts = [
        'id_keranjang' => 'integer',
        'id_paket' => 'integer',
        'jumlah' => 'integer',
        'harga_satuan' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relasi ke Keranjang
    public function keranjang()
    {
        return $this->belongsTo(Keranjang::class, 'id_keranjang', 'id_keranjang');
    }

    // Relasi ke Layanan (Paket)
    public function layanan()
    {
        return $this->belongsTo(Layanan::class, 'id_paket', 'id_layanan');
    }
}
