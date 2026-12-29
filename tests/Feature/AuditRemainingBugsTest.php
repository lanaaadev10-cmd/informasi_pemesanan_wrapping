<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Models\DetailKeranjang;
use App\Models\DetailPesanan;
use App\Models\FormPesanan;
use App\Models\Keranjang;
use App\Models\Layanan;
use App\Models\Pesanan;
use App\Models\User;
use App\Services\EstimasiDurasiService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Audit lanjutan atas 5 bug yang masih terbuka pada commit 585b4c8.
 * Dipakai sebagai pembuktian sebelum perbaikan (FAILED) dan regresi setelah perbaikan (PASS).
 */
class AuditRemainingBugsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(\Illuminate\Routing\Middleware\ThrottleRequests::class);
        $this->seed(\Database\Seeders\RolesTableSeeder::class);
        $this->seed(\Database\Seeders\PermissionsTableSeeder::class);
    }

    private function adminUser(): User
    {
        $admin = User::factory()->create([
            'email' => 'audit-admin@example.com',
            'email_verified_at' => now(),
        ]);
        $admin->assignRole('admin');
        $admin->givePermissionTo('laporan view');

        return $admin;
    }

    /** BUG-04 (sisa): /admin/login dengan intended /dashboard harus ke /admin, bukan 403 */
    public function test_bug04_admin_login_via_admin_login_with_intended_dashboard(): void
    {
        $admin = $this->adminUser();

        // Guest membuka /dashboard -> menyimpan url.intended = /dashboard
        $this->get('/dashboard')->assertRedirect('/login');
        $this->assertEquals(url('/dashboard'), session('url.intended'));

        $response = $this->post('/admin/login', [
            'email' => $admin->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(url('/admin'));
    }

    /** BUG-11: tanggal custom tidak valid di /admin/laporan tidak boleh HTTP 500 */
    public function test_bug11_laporan_invalid_custom_dates_should_not_throw_500(): void
    {
        $admin = $this->adminUser();

        $response = $this->actingAs($admin)->get(
            '/admin/laporan?type=custom&start_date=invalid-date&end_date=bad-date'
        );

        $this->assertLessThan(500, $response->status(), 'Tanggal invalid tidak boleh memicu HTTP 500');
    }

    /** BUG-12: checkout harus atomik dan rollback bila FormPesanan gagal */
    public function test_bug12_checkout_rollback_when_form_pesanan_fails(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $user->assignRole('user');

        $layanan = Layanan::create([
            'nama_layanan' => 'Paket Audit Transaksi',
            'deskripsi' => 'Test',
            'harga' => 450000,
            'tipe_layanan' => 'fix',
            'kategori' => 'mobil',
            'tipe_paket' => 'wrapping',
            'jenis_layanan' => 'paket',
            'estimasi_waktu' => '2 Hari',
            'is_active' => true,
        ]);

        $keranjang = Keranjang::create(['id_user' => $user->id, 'status' => 'active']);
        $item = DetailKeranjang::create([
            'id_keranjang' => $keranjang->id_keranjang,
            'id_paket' => $layanan->id_layanan,
            'jumlah' => 1,
            'harga_satuan' => 450000,
            'subtotal' => 450000,
        ]);

        // Simulasikan kegagalan tepat saat membuat FormPesanan
        FormPesanan::creating(function () {
            throw new \RuntimeException('Simulasi kegagalan FormPesanan');
        });

        try {
            $this->actingAs($user)->post(route('pesanan.checkout.store'), [
                'nama_pemesan' => $user->name,
                'no_hp' => '6281234567890',
                'alamat_pengiriman' => 'Jl. Audit No. 1',
                'model_kendaraan' => 'Vespa LX 125',
                'warna_kendaraan' => 'Hitam',
                'nomor_polisi' => 'B 1234 XYZ',
                'tahun_produksi' => 2022,
                'lokasi_pengerjaan' => 'toko',
                'jadwal_pengerjaan' => now()->addDays(3)->toDateString(),
                'selected_ids' => [$item->id_detail],
            ]);
        } catch (\Throwable $e) {
            // Exception boleh bubble; yang diuji adalah tidak ada orphan record
        }

        $this->assertDatabaseCount('pesanans', 0);
        $this->assertDatabaseCount('detail_pesanans', 0);
        $this->assertDatabaseCount('form_pesanans', 0);
        $this->assertDatabaseHas('detail_keranjangs', ['id_detail' => $item->id_detail]);
    }

    /** BUG-13: satuan Jam tidak boleh dihitung sebagai Hari */
    public function test_bug13_parse_hari_jam_not_counted_as_days(): void
    {
        $service = app(EstimasiDurasiService::class);

        $this->assertLessThanOrEqual(1, $service->parseHari('3 - 4 Jam'));
        $this->assertLessThanOrEqual(1, $service->parseHari('12 Jam'));
    }

    /** BUG-14: tidak ada dead route logout.post pada routes/web.php */
    public function test_bug14_no_dead_logout_post_route_in_web_php(): void
    {
        $source = file_get_contents(base_path('routes/web.php'));
        $this->assertStringNotContainsString("->name('logout.post')", $source);
        $this->assertNotNull(app('router')->getRoutes()->getByName('logout'));
    }
}
