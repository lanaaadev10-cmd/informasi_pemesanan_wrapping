<?php

namespace Tests\Feature;

use App\Models\DetailKeranjang;
use App\Models\DetailPesanan;
use App\Models\FormPesanan;
use App\Models\Keranjang;
use App\Models\Layanan;
use App\Models\Pesanan;
use App\Models\User;
use App\Services\EstimasiDurasiService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class RetestBug03aTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected Layanan $layananDuaHari;

    protected Layanan $layananLimaHari;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutMiddleware(\Illuminate\Routing\Middleware\ThrottleRequests::class);
        $this->seed(\Database\Seeders\RolesTableSeeder::class);

        $this->user = User::factory()->create([
            'name' => 'Pelanggan Estimasi',
            'email' => 'estimasi@wrapping.local',
            'email_verified_at' => now(),
        ]);
        $this->user->assignRole('user');

        $this->layananDuaHari = Layanan::create([
            'nama_layanan' => 'Paket Wrapping Dua Hari',
            'deskripsi' => 'Paket wrapping estimasi dua hari',
            'harga' => 150000,
            'tipe_layanan' => 'fix',
            'kategori' => 'mobil',
            'tipe_paket' => 'wrapping',
            'jenis_layanan' => 'paket',
            'estimasi_waktu' => '2 Hari',
            'is_active' => true,
        ]);

        $this->layananLimaHari = Layanan::create([
            'nama_layanan' => 'Paket Wrapping Lima Hari',
            'deskripsi' => 'Paket wrapping estimasi lima hari',
            'harga' => 200000,
            'tipe_layanan' => 'fix',
            'kategori' => 'mobil',
            'tipe_paket' => 'wrapping',
            'jenis_layanan' => 'paket',
            'estimasi_waktu' => '4 - 5 Hari Kerja',
            'is_active' => true,
        ]);
    }

    public function test_service_estimasi_memakai_batas_atas_rentang_dan_default(): void
    {
        $service = new EstimasiDurasiService;

        $this->assertSame(2, $service->parseHari('2 Hari'));
        $this->assertSame(5, $service->parseHari('4 - 5 Hari Kerja'));
        $this->assertSame(5, $service->parseHari(''));
        $this->assertSame(3, $service->parseHari('1 s.d. 3 hari'));
    }

    public function test_service_estimasi_multi_layanan_memakai_durasi_terlama(): void
    {
        $service = new EstimasiDurasiService;

        $details = collect([
            (object) ['layanan' => $this->layananDuaHari],
            (object) ['layanan' => $this->layananLimaHari],
        ]);

        $hasil = $service->untukDetails($details);

        $this->assertSame(5, $hasil['hari']);
        $this->assertSame('5 Hari (durasi terlama)', $hasil['label']);
        $this->assertCount(2, $hasil['rincian']);
        $this->assertSame('2 Hari', $hasil['rincian'][0]['durasi']);
        $this->assertSame('4 - 5 Hari Kerja', $hasil['rincian'][1]['durasi']);
    }

    public function test_total_dan_estimasi_konsisten_di_keranjang_review_dan_daftar_pesanan(): void
    {
        $keranjang = Keranjang::create([
            'id_user' => $this->user->id,
            'status' => 'active',
        ]);

        $item = DetailKeranjang::create([
            'id_keranjang' => $keranjang->id_keranjang,
            'id_paket' => $this->layananDuaHari->id_layanan,
            'jumlah' => 3,
            'harga_satuan' => 150000,
            'subtotal' => 450000,
        ]);

        $this->actingAs($this->user)
            ->get(route('keranjang.index'))
            ->assertOk()
            ->assertSee('Rp 450.000')
            ->assertSee('2 Hari');

        $this->actingAs($this->user)
            ->get(route('pesanan.checkout.form', ['selected' => [$item->id_detail]]))
            ->assertOk()
            ->assertSee('Rp 450.000')
            ->assertSee('2 Hari');

        $jadwal = Carbon::tomorrow()->toDateString();

        $response = $this->actingAs($this->user)->post(route('pesanan.checkout.store'), [
            'nama_pemesan' => $this->user->name,
            'no_hp' => '6281234567890',
            'alamat_pengiriman' => 'Jl. Sudirman No. 12, Jakarta',
            'model_kendaraan' => 'Porsche 911 GT3',
            'warna_kendaraan' => 'Hitam Doff',
            'nomor_polisi' => 'B 1234 XYZ',
            'tahun_produksi' => 2022,
            'lokasi_pengerjaan' => 'toko',
            'jadwal_pengerjaan' => $jadwal,
            'selected_ids' => [$item->id_detail],
        ]);

        $response->assertRedirect();

        $pesanan = Pesanan::where('id_user', $this->user->id)->latest('id_pesanan')->firstOrFail();
        $this->assertEquals(450000, (float) $pesanan->total_harga);
        $this->assertSame('2 Hari', $pesanan->form->estimasi_durasi);
        $this->assertDatabaseHas('form_pesanans', [
            'id_pesanan' => $pesanan->id_pesanan,
            'estimasi_durasi' => '2 Hari',
        ]);
        $this->assertDatabaseHas('detail_pesanans', [
            'id_pesanan' => $pesanan->id_pesanan,
            'id_paket' => $this->layananDuaHari->id_layanan,
            'jumlah' => 3,
        ]);

        $pesanan->update(['status' => Pesanan::STATUS_DIKONFIRMASI]);

        $this->actingAs($this->user)
            ->get(route('pesanan.index'))
            ->assertOk()
            ->assertSee('Rp 450.000')
            ->assertSee(Carbon::parse($jadwal)->addDays(2)->translatedFormat('d M Y'))
            ->assertSee('2 Hari');
    }

    public function test_checkout_multi_layanan_menyimpan_estimasi_terlama(): void
    {
        $keranjang = Keranjang::create([
            'id_user' => $this->user->id,
            'status' => 'active',
        ]);

        $item1 = DetailKeranjang::create([
            'id_keranjang' => $keranjang->id_keranjang,
            'id_paket' => $this->layananDuaHari->id_layanan,
            'jumlah' => 1,
            'harga_satuan' => 150000,
            'subtotal' => 150000,
        ]);
        $item2 = DetailKeranjang::create([
            'id_keranjang' => $keranjang->id_keranjang,
            'id_paket' => $this->layananLimaHari->id_layanan,
            'jumlah' => 1,
            'harga_satuan' => 200000,
            'subtotal' => 200000,
        ]);

        $response = $this->actingAs($this->user)->post(route('pesanan.checkout.store'), [
            'nama_pemesan' => $this->user->name,
            'no_hp' => '6281234567890',
            'alamat_pengiriman' => 'Jl. Merdeka No. 1',
            'model_kendaraan' => 'BMW M4',
            'warna_kendaraan' => 'Putih',
            'tahun_produksi' => 2021,
            'lokasi_pengerjaan' => 'toko',
            'jadwal_pengerjaan' => Carbon::tomorrow()->toDateString(),
            'selected_ids' => [$item1->id_detail, $item2->id_detail],
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('form_pesanans', [
            'estimasi_durasi' => '5 Hari (durasi terlama)',
        ]);
    }
}
