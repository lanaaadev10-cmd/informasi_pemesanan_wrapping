<?php

namespace Tests\Feature;

use App\Helpers\StaticContent;
use App\Models\DetailPesanan;
use App\Models\FormulirPesanan;
use App\Models\Layanan;
use App\Models\Pesanan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RetestBug06cTest extends TestCase
{
    use RefreshDatabase;

    protected User $customer;

    protected Layanan $layanan;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(\Database\Seeders\RolesTableSeeder::class);

        $this->customer = User::factory()->create([
            'email' => 'customer06c@example.com',
            'email_verified_at' => now(),
        ]);
        $this->customer->assignRole('user');

        $this->layanan = Layanan::create([
            'nama_layanan' => 'Full Wrap Tanpa Foto',
            'kategori' => 'mobil',
            'tipe_layanan' => 'fix',
            'jenis_layanan' => 'paket',
            'harga' => 450000,
            'estimasi_waktu' => '2 Hari',
            'foto_contoh' => 'images/layanan/foto-tidak-ada.jpg',
            'is_active' => true,
        ]);
    }

    private function buatPesanan(string $status = Pesanan::STATUS_DIKONFIRMASI): Pesanan
    {
        $pesanan = Pesanan::create([
            'id_user' => $this->customer->id,
            'kode_pesanan' => 'PSN-06C-' . uniqid(),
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
            'jadwal_pengerjaan' => now()->addDay()->toDateString(),
        ]);

        return $pesanan;
    }

    public function test_detail_dan_daftar_pesanan_menampilkan_teks_belum_dimuat_saat_foto_hilang(): void
    {
        $fallbackPath = public_path('images/foto-belum-dimuat.png');
        $fallbackBackup = file_exists($fallbackPath) ? file_get_contents($fallbackPath) : null;

        if ($fallbackBackup !== null) {
            @unlink($fallbackPath);
        }

        try {
            $pesanan = $this->buatPesanan();

            $this->assertNull(StaticContent::fotoUrlAtauNull('images/layanan/foto-tidak-ada.jpg'));

            $this->actingAs($this->customer)
                ->get(route('pesanan.show', $pesanan->id_pesanan))
                ->assertOk()
                ->assertSee('Foto belum dimuat')
                ->assertDontSee('images/placeholder.svg');

            $this->actingAs($this->customer)
                ->get(route('pesanan.index'))
                ->assertOk()
                ->assertSee('Foto belum dimuat')
                ->assertDontSee('images/placeholder.svg');
        } finally {
            if ($fallbackBackup !== null) {
                file_put_contents($fallbackPath, $fallbackBackup);
            }
        }
    }

    public function test_foto_pengganti_digunakan_jika_file_fallback_tersedia(): void
    {
        $fallbackPath = public_path('images/foto-belum-dimuat.png');
        $fallbackBackup = file_exists($fallbackPath) ? file_get_contents($fallbackPath) : null;

        if ($fallbackBackup === null) {
            $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=');
            file_put_contents($fallbackPath, $png);
        }

        try {
            $url = StaticContent::fotoUrlAtauNull('images/layanan/foto-tidak-ada.jpg');
            $this->assertNotNull($url);
            $this->assertStringContainsString('images/foto-belum-dimuat.png', $url);

            $pesanan = $this->buatPesanan();

            $response = $this->actingAs($this->customer)->get(route('pesanan.show', $pesanan->id_pesanan));
            $response->assertOk();
            $response->assertSee('images/foto-belum-dimuat.png');
            $response->assertDontSee('Foto belum dimuat');
        } finally {
            if ($fallbackBackup === null) {
                @unlink($fallbackPath);
            } else {
                file_put_contents($fallbackPath, $fallbackBackup);
            }
        }
    }
}
