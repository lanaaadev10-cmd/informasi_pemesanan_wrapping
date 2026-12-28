<?php

namespace Tests\Feature;

use App\Models\DetailKeranjang;
use App\Models\Keranjang;
use App\Models\Layanan;
use App\Models\Pesanan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RetestBug09Test extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected Layanan $layanan;

    protected DetailKeranjang $item;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutMiddleware(\Illuminate\Routing\Middleware\ThrottleRequests::class);
        $this->seed(\Database\Seeders\RolesTableSeeder::class);

        $this->user = User::factory()->create([
            'email' => 'tahun09@example.com',
            'email_verified_at' => now(),
        ]);
        $this->user->assignRole('user');

        $this->layanan = Layanan::create([
            'nama_layanan' => 'Paket Wrapping Test',
            'deskripsi' => 'Test',
            'harga' => 450000,
            'tipe_layanan' => 'fix',
            'kategori' => 'mobil',
            'tipe_paket' => 'wrapping',
            'jenis_layanan' => 'paket',
            'estimasi_waktu' => '2 Hari',
            'is_active' => true,
        ]);

        $keranjang = Keranjang::create([
            'id_user' => $this->user->id,
            'status' => 'active',
        ]);

        $this->item = DetailKeranjang::create([
            'id_keranjang' => $keranjang->id_keranjang,
            'id_paket' => $this->layanan->id_layanan,
            'jumlah' => 1,
            'harga_satuan' => 450000,
            'subtotal' => 450000,
        ]);
    }

    protected function payload(array $override = []): array
    {
        return array_merge([
            'nama_pemesan' => $this->user->name,
            'no_hp' => '6281234567890',
            'alamat_pengiriman' => 'Jl. Sudirman No. 12',
            'model_kendaraan' => 'Porsche 911 GT3',
            'warna_kendaraan' => 'Hitam Doff',
            'nomor_polisi' => 'B 1234 XYZ',
            'tahun_produksi' => 2022,
            'lokasi_pengerjaan' => 'toko',
            'jadwal_pengerjaan' => now()->addDays(2)->toDateString(),
            'selected_ids' => [$this->item->id_detail],
        ], $override);
    }

    public function test_tahun_produksi_tidak_valid_ditolak_dengan_pesan_inline(): void
    {
        $max = date('Y') + 1;
        $pesan = "Tahun produksi harus berupa angka antara 1900 dan {$max}.";

        $invalidValues = ['', -1, 0, 1899, $max + 1, 'abc'];

        foreach ($invalidValues as $value) {
            $response = $this->actingAs($this->user)
                ->from(route('pesanan.checkout.form', ['selected' => [$this->item->id_detail]]))
                ->post(route('pesanan.checkout.store'), $this->payload(['tahun_produksi' => $value]));

            $response->assertSessionHasErrors('tahun_produksi');
            $expected = $value === '' ? 'Tahun produksi wajib diisi.' : $pesan;
            $this->assertSame($expected, session('errors')->first('tahun_produksi'));
        }

        $this->assertDatabaseCount('pesanans', 0);

        $this->actingAs($this->user)
            ->withSession(['selected_cart_' . $this->user->id => [$this->item->id_detail]])
            ->get(route('pesanan.checkout.form', ['selected' => [$this->item->id_detail]]))
            ->assertOk()
            ->assertSee($pesan)
            ->assertSee('id="error_tahun"', false);
    }

    public function test_tahun_produksi_valid_pada_batas_diterima_dan_disimpan(): void
    {
        $response = $this->actingAs($this->user)->post(
            route('pesanan.checkout.store'),
            $this->payload(['tahun_produksi' => 1900])
        );

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('form_pesanans', ['tahun_produksi' => 1900]);

        $max = date('Y') + 1;
        $user2 = User::factory()->create(['email' => 'tahun09b@example.com', 'email_verified_at' => now()]);
        $user2->assignRole('user');
        $cart2 = Keranjang::create(['id_user' => $user2->id, 'status' => 'active']);
        $item2 = DetailKeranjang::create([
            'id_keranjang' => $cart2->id_keranjang,
            'id_paket' => $this->layanan->id_layanan,
            'jumlah' => 1,
            'harga_satuan' => 450000,
            'subtotal' => 450000,
        ]);

        $response2 = $this->actingAs($user2)->post(
            route('pesanan.checkout.store'),
            $this->payload([
                'nama_pemesan' => $user2->name,
                'tahun_produksi' => $max,
                'selected_ids' => [$item2->id_detail],
            ])
        );

        $response2->assertRedirect();
        $response2->assertSessionHasNoErrors();
        $this->assertDatabaseHas('form_pesanans', ['tahun_produksi' => $max]);
    }
}
