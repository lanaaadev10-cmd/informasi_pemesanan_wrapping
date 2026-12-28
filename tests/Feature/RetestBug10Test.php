<?php

namespace Tests\Feature;

use App\Models\DetailKeranjang;
use App\Models\Keranjang;
use App\Models\Layanan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RetestBug10Test extends TestCase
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
            'email' => 'whatsapp10@example.com',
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

    public function test_nomor_whatsapp_tidak_valid_ditolak_dan_pesan_tampil_inline(): void
    {
        $pesan = 'Nomor WhatsApp harus diawali 628 dan hanya berisi angka, contoh: 6281234567890.';

        $invalidValues = [
            '081234567890',
            '+6281234567890',
            '6280123456789',
            '628123',
            '62812345678901234',
            '62812abc7890',
            '628 1234 5678',
            '',
        ];

        foreach ($invalidValues as $value) {
            $response = $this->actingAs($this->user)
                ->from(route('pesanan.checkout.form', ['selected' => [$this->item->id_detail]]))
                ->post(route('pesanan.checkout.store'), $this->payload(['no_hp' => $value]));

            $response->assertSessionHasErrors('no_hp');
            $expected = $value === '' ? 'Nomor handphone/WhatsApp wajib diisi.' : $pesan;
            $this->assertSame($expected, session('errors')->first('no_hp'));
        }

        $this->assertDatabaseCount('pesanans', 0);

        $this->actingAs($this->user)
            ->withSession(['selected_cart_' . $this->user->id => [$this->item->id_detail]])
            ->get(route('pesanan.checkout.form', ['selected' => [$this->item->id_detail]]))
            ->assertOk()
            ->assertSee($pesan)
            ->assertSee('id="error_no_hp"', false)
            ->assertSee('const WA_REGEX = /^628[1-9][0-9]{7,10}$/;', false)
            ->assertSee('const MAX_TAHUN_PRODUKSI', false);
    }

    public function test_nomor_whatsapp_format_628_valid_diterima_dan_disimpan(): void
    {
        $response = $this->actingAs($this->user)->post(
            route('pesanan.checkout.store'),
            $this->payload(['no_hp' => '6281234567890'])
        );

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('form_pesanans', ['no_hp' => '6281234567890']);
    }
}
