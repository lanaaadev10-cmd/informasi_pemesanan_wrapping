<?php

namespace Tests\Unit;

use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\Layanan;
use App\Models\Pesanan;
use App\Models\User;
use App\Services\OfflinePesananService;
use Database\Seeders\RolesTableSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;


class OfflinePesananServiceTest extends TestCase
{
    use RefreshDatabase;

  
    public function test_admin_dapat_membuat_pesanan_offline_dan_pembayaran_tersimpan(): void
    {
       
        $this->seed(RolesTableSeeder::class);

        $admin = User::factory()->create();

        $layanan = Layanan::create([
            'nama_layanan'  => 'Full Body Wrap Glossy',
            'harga'         => 3500000,
            'tipe_layanan'  => 'fix',
            'jenis_layanan' => 'paket',
            'is_active'     => true,
        ]);

      
        $service = app(OfflinePesananService::class);

        $pesanan = $service->createOfflineOrder([
            'customer_name'   => 'Budi Walk-In',
            'phone'           => '081234567890',
            'layanan_id'      => $layanan->id_layanan,
            'booking_date'    => '2026-12-10',
            'model_kendaraan' => 'Honda Civic Turbo',
            'admin_id'        => $admin->id,
        ]);

    
        $this->assertNotNull($pesanan);

        // assertStringStartsWith: memastikan kode pesanan diawali 'PSN-OFF-'
        $this->assertStringStartsWith('PSN-OFF-', $pesanan->kode_pesanan);

        // assertEquals: memastikan nilai pesanan sesuai yang diharapkan
        $this->assertEquals('offline', $pesanan->order_source);
        $this->assertEquals(Pesanan::STATUS_SEDANG_DIPROSES, $pesanan->status);
        $this->assertEquals(3500000.0, (float) $pesanan->total_harga);

        // assertDatabaseHas: mengecek langsung ke tabel 'pesanans' di database test
        $this->assertDatabaseHas('pesanans', [
            'id_pesanan'    => $pesanan->id_pesanan,
            'customer_name' => 'Budi Walk-In',
            'order_source'  => 'offline',
        ]);

        // Ambil data pembayaran milik pesanan ini (app/Models/Pembayaran.php)
        $pembayaran = $pesanan->pembayaran()->first();

        // assertNotNull: memastikan record pembayaran ikut terbuat
        $this->assertNotNull($pembayaran);

        // assertEquals: memastikan nominal bayar lunas, metode cash, dan status sudah dibayar
        $this->assertEquals(3500000.0, (float) $pembayaran->jumlah_bayar);
        $this->assertEquals(PaymentMethod::CASH, $pembayaran->metode_pembayaran);
        $this->assertEquals(PaymentStatus::VERIFIED, $pembayaran->status);

        // assertDatabaseHas: mengecek langsung ke tabel 'pembayarans' di database test
        $this->assertDatabaseHas('pembayarans', [
            'id_pesanan'       => $pesanan->id_pesanan,
            'jumlah_bayar'     => 3500000,
            'verifikasi_admin' => 'diverifikasi',
        ]);
    }
}
