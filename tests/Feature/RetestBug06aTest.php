<?php

namespace Tests\Feature;

use App\Models\DetailPesanan;
use App\Models\FormulirPesanan;
use App\Models\Layanan;
use App\Models\Pesanan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RetestBug06aTest extends TestCase
{
    use RefreshDatabase;

    protected User $customer;
    protected Layanan $layanan;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(\Database\Seeders\RolesTableSeeder::class);

        $this->customer = User::factory()->create([
            'email' => 'customer06a@example.com',
            'email_verified_at' => now(),
        ]);
        $this->customer->assignRole('user');

        $this->layanan = Layanan::create([
            'nama_layanan' => 'Full Wrap Test',
            'kategori' => 'mobil',
            'tipe_layanan' => 'fix',
            'jenis_layanan' => 'paket',
            'harga' => 450000,
            'estimasi_waktu' => '2 Hari',
            'is_active' => true,
        ]);
    }

    private function buatPesanan(string $status, string $kode = 'PSN-06A'): Pesanan
    {
        $pesanan = Pesanan::create([
            'id_user' => $this->customer->id,
            'kode_pesanan' => $kode,
            'tanggal_pesan' => now(),
            'status' => $status,
            'total_harga' => 450000,
        ]);

        DetailPesanan::create([
            'id_pesanan' => $pesanan->id_pesanan,
            'id_paket' => $this->layanan->id_layanan,
            'jumlah' => 1,
            'harga_satuan' => 450000,
            'subtotal' => 450000,
        ]);

        FormulirPesanan::create([
            'id_pesanan' => $pesanan->id_pesanan,
            'nama_pemesan' => $this->customer->name,
            'no_hp' => '6281234567890',
            'alamat_pengiriman' => 'Banyuwangi',
            'model_kendaraan' => 'Avanza',
            'warna_kendaraan' => 'Hitam',
        ]);

        return $pesanan;
    }

    public function test_pesanan_selesai_tidak_menampilkan_instruksi_transfer_atau_badge_tagihan_aktif(): void
    {
        $pesanan = $this->buatPesanan(Pesanan::STATUS_SELESAI, 'PSN-06A-SELESAI');

        $response = $this->actingAs($this->customer)->get(route('pesanan.show', $pesanan->id_pesanan));

        $response->assertOk();
        $response->assertSee('Pesanan Selesai');
        $response->assertDontSee('Detail Transfer');
        $response->assertDontSee('Menunggu Pembayaran');
        $response->assertDontSee('Pembayaran Manual');
        $response->assertDontSee('Pastikan Anda mentransfer');
        $response->assertDontSee('Penting:');
    }

    public function test_pesanan_menunggu_pembayaran_tetap_menampilkan_instruksi_dan_form_upload(): void
    {
        $pesanan = $this->buatPesanan(Pesanan::STATUS_MENUNGGU_PEMBAYARAN, 'PSN-06A-BAYAR');

        $response = $this->actingAs($this->customer)->get(route('pesanan.show', $pesanan->id_pesanan));

        $response->assertOk();
        $response->assertSee('Detail Transfer');
        $response->assertSee('Menunggu Pembayaran');
        $response->assertSee('Upload Bukti Pembayaran');
        $response->assertSee('Pastikan Anda mentransfer');
    }

    public function test_status_selain_menunggu_pembayaran_tidak_menampilkan_instruksi_transfer(): void
    {
        $statuses = [
            Pesanan::STATUS_MENUNGGU_KONFIRMASI_ADMIN,
            Pesanan::STATUS_MENUNGGU_VERIFIKASI_PEMBAYARAN,
            Pesanan::STATUS_DIKONFIRMASI,
            Pesanan::STATUS_SEDANG_DIPROSES,
            Pesanan::STATUS_DITOLAK,
        ];

        foreach ($statuses as $index => $status) {
            $pesanan = $this->buatPesanan($status, 'PSN-06A-' . $index);

            $response = $this->actingAs($this->customer)->get(route('pesanan.show', $pesanan->id_pesanan));

            $response->assertOk();
            $response->assertDontSee('Detail Transfer');
            $response->assertDontSee('Pastikan Anda mentransfer');
        }
    }
}
