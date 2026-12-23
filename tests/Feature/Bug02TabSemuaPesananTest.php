<?php

use App\Models\Pesanan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('menampilkan seluruh 7 status pesanan pada tab semua dan mengisolasi akun lain', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();

    $statuses = [
        Pesanan::STATUS_MENUNGGU_KONFIRMASI_ADMIN,
        Pesanan::STATUS_MENUNGGU_PEMBAYARAN,
        Pesanan::STATUS_MENUNGGU_VERIFIKASI_PEMBAYARAN,
        Pesanan::STATUS_DIKONFIRMASI,
        Pesanan::STATUS_SEDANG_DIPROSES,
        Pesanan::STATUS_SELESAI,
        Pesanan::STATUS_DITOLAK,
    ];

    foreach ($statuses as $i => $status) {
        Pesanan::create([
            'kode_pesanan' => 'PSN-TEST-' . ($i + 1),
            'id_user' => $user->id,
            'status' => $status,
            'total_harga' => 450000,
            'tanggal_pesan' => now(),
        ]);
    }

    Pesanan::create([
        'kode_pesanan' => 'PSN-OTHER-1',
        'id_user' => $otherUser->id,
        'status' => Pesanan::STATUS_SELESAI,
        'total_harga' => 450000,
        'tanggal_pesan' => now(),
    ]);

    $response = $this->actingAs($user)->get(route('pesanan.index'));

    $response->assertOk();
    expect($response->viewData('pesanans')->total())->toBe(7);
});