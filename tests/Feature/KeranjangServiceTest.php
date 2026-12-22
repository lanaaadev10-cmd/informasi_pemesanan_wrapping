<?php

namespace Tests\Feature;

use App\Models\DetailKeranjang;
use App\Models\Keranjang;
use App\Models\Layanan;
use App\Models\User;
use App\Services\KeranjangService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Test Suite untuk KeranjangService
 *
 * Mencakup semua metode:
 *   - getOrCreateCart()
 *   - addItem()
 *   - updateItem()
 *   - removeItem()
 *   - clearCart()
 *   - getCartSummary()
 *   - isCartEmpty()
 *   - isItemInCart()
 *   - getCartItemCount()
 *   - canAddMoreItems()
 */
class KeranjangServiceTest extends TestCase
{
    use RefreshDatabase;

    protected KeranjangService $service;
    protected User $user;
    protected Layanan $layanan1;
    protected Layanan $layanan2;
    protected Layanan $layanan3;
    protected Layanan $layanan4;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(\Database\Seeders\RolesTableSeeder::class);

        $this->user = User::factory()->create([
            'name'              => 'Test User Keranjang',
            'email'             => 'testkeranjang@wrapping.local',
            'email_verified_at' => now(),
        ]);
        $this->user->assignRole('user');

        $this->service = new KeranjangService();

        $this->layanan1 = Layanan::create([
            'nama_layanan'   => 'Paket Full Wrap Satin',
            'deskripsi'      => 'Wrapping seluruh body satin finish',
            'harga'          => 100000,
            'tipe_layanan'   => 'Mobil',
            'kategori'       => 'mobil',
            'tipe_paket'     => 'wrapping',
            'jenis_layanan'  => 'paket',
            'estimasi_waktu' => '2 Hari',
            'is_active'      => true,
        ]);

        $this->layanan2 = Layanan::create([
            'nama_layanan'   => 'Kaca Film Ceramic',
            'deskripsi'      => 'Film tolak panas premium',
            'harga'          => 150000,
            'tipe_layanan'   => 'Mobil',
            'kategori'       => 'mobil',
            'tipe_paket'     => 'window-film',
            'jenis_layanan'  => 'paket',
            'estimasi_waktu' => '1 Hari',
            'is_active'      => true,
        ]);

        $this->layanan3 = Layanan::create([
            'nama_layanan'   => 'Decal Striping Sport',
            'deskripsi'      => 'Striping custom decal racing',
            'harga'          => 200000,
            'tipe_layanan'   => 'Mobil',
            'kategori'       => 'mobil',
            'tipe_paket'     => 'custom',
            'jenis_layanan'  => 'paket',
            'estimasi_waktu' => '1 Hari',
            'is_active'      => true,
        ]);

        $this->layanan4 = Layanan::create([
            'nama_layanan'   => 'Paint Protection Film',
            'deskripsi'      => 'Lapisan pelindung cat anti gores',
            'harga'          => 250000,
            'tipe_layanan'   => 'Mobil',
            'kategori'       => 'mobil',
            'tipe_paket'     => 'ppf',
            'jenis_layanan'  => 'paket',
            'estimasi_waktu' => '3 Hari',
            'is_active'      => true,
        ]);
    }

    // =========================================================================
    // getOrCreateCart()
    // =========================================================================

    public function test_getOrCreateCart_membuat_keranjang_baru_jika_belum_ada(): void
    {
        $this->assertDatabaseMissing('keranjangs', ['id_user' => $this->user->id]);

        $keranjang = $this->service->getOrCreateCart($this->user->id);

        $this->assertInstanceOf(Keranjang::class, $keranjang);
        $this->assertEquals($this->user->id, $keranjang->id_user);
        $this->assertEquals('active', $keranjang->status);
        $this->assertDatabaseHas('keranjangs', [
            'id_user' => $this->user->id,
            'status'  => 'active',
        ]);
    }

    public function test_getOrCreateCart_mengembalikan_keranjang_yang_sudah_ada(): void
    {
        $existing = Keranjang::create([
            'id_user' => $this->user->id,
            'status'  => 'active',
        ]);

        $keranjang = $this->service->getOrCreateCart($this->user->id);

        $this->assertEquals($existing->id_keranjang, $keranjang->id_keranjang);
        $this->assertCount(
            1,
            Keranjang::where('id_user', $this->user->id)->where('status', 'active')->get()
        );
    }

    // =========================================================================
    // addItem()
    // =========================================================================

    public function test_addItem_menambahkan_paket_baru_ke_keranjang(): void
    {
        $keranjang = $this->service->addItem(
            $this->user->id,
            $this->layanan1->id_layanan,
            quantity: 2
        );

        $this->assertCount(1, $keranjang->details);

        $detail = $keranjang->details->first();
        $this->assertEquals($this->layanan1->id_layanan, $detail->id_paket);
        $this->assertEquals(2, $detail->jumlah);
        $this->assertEquals(100000, (float) $detail->harga_satuan);
        $this->assertEquals(200000, (float) $detail->subtotal); // 2 × 100.000

        $this->assertDatabaseHas('detail_keranjangs', [
            'id_paket'     => $this->layanan1->id_layanan,
            'jumlah'       => 2,
            'harga_satuan' => 100000,
            'subtotal'     => 200000,
        ]);
    }

    public function test_addItem_menambah_quantity_jika_paket_sudah_ada(): void
    {
        $this->service->addItem($this->user->id, $this->layanan1->id_layanan, 1);
        $keranjang = $this->service->addItem($this->user->id, $this->layanan1->id_layanan, 2);

        $this->assertCount(1, $keranjang->details);

        $detail = $keranjang->details->first();
        $this->assertEquals(3, $detail->jumlah);         // 1 + 2 = 3
        $this->assertEquals(300000, (float) $detail->subtotal); // 3 × 100.000
    }

    public function test_addItem_melempar_exception_jika_sudah_3_paket_unik(): void
    {
        $this->service->addItem($this->user->id, $this->layanan1->id_layanan, 1);
        $this->service->addItem($this->user->id, $this->layanan2->id_layanan, 1);
        $this->service->addItem($this->user->id, $this->layanan3->id_layanan, 1);

        $this->expectException(\Exception::class);
        $this->expectExceptionMessageMatches('/Maksimal hanya 3 paket/');

        $this->service->addItem($this->user->id, $this->layanan4->id_layanan, 1);
    }

    public function test_addItem_update_qty_tetap_diizinkan_meski_sudah_3_paket_unik(): void
    {
        $this->service->addItem($this->user->id, $this->layanan1->id_layanan, 1);
        $this->service->addItem($this->user->id, $this->layanan2->id_layanan, 1);
        $this->service->addItem($this->user->id, $this->layanan3->id_layanan, 1);

        $keranjang = $this->service->addItem($this->user->id, $this->layanan1->id_layanan, 5);

        $detail = $keranjang->details->where('id_paket', $this->layanan1->id_layanan)->first();
        $this->assertEquals(6, $detail->jumlah); // 1 + 5
    }

    public function test_addItem_menghitung_subtotal_dari_harga_layanan(): void
    {
        $keranjang = $this->service->addItem($this->user->id, $this->layanan2->id_layanan, 3);

        $detail = $keranjang->details->first();
        $this->assertEquals(150000, (float) $detail->harga_satuan);
        $this->assertEquals(450000, (float) $detail->subtotal); // 3 × 150.000
    }

    // =========================================================================
    // updateItem()
    // =========================================================================

    public function test_updateItem_mengubah_jumlah_dan_recalculate_subtotal(): void
    {
        $this->service->addItem($this->user->id, $this->layanan1->id_layanan, 1);

        $keranjang = $this->service->getOrCreateCart($this->user->id);
        $keranjang->load('details');
        $idDetail = $keranjang->details->first()->id_detail;

        $result = $this->service->updateItem($this->user->id, $idDetail, 4);

        $updated = $result->details->where('id_detail', $idDetail)->first();
        $this->assertEquals(4, $updated->jumlah);
        $this->assertEquals(400000, (float) $updated->subtotal);  // 4 × 100.000
        $this->assertEquals(100000, (float) $updated->harga_satuan); // tidak berubah
    }

    public function test_updateItem_gagal_jika_detail_bukan_milik_user(): void
    {
        $userLain = User::factory()->create(['email_verified_at' => now()]);
        $userLain->assignRole('user');

        $this->service->addItem($userLain->id, $this->layanan1->id_layanan, 1);
        $keranjangLain = $this->service->getOrCreateCart($userLain->id);
        $keranjangLain->load('details');
        $detailLain = $keranjangLain->details->first();

        $this->expectException(\Illuminate\Database\Eloquent\ModelNotFoundException::class);

        $this->service->updateItem($this->user->id, $detailLain->id_detail, 99);
    }

    // =========================================================================
    // removeItem()
    // =========================================================================

    public function test_removeItem_menghapus_satu_item_dari_keranjang(): void
    {
        $this->service->addItem($this->user->id, $this->layanan1->id_layanan, 1);
        $this->service->addItem($this->user->id, $this->layanan2->id_layanan, 1);

        $keranjang = $this->service->getOrCreateCart($this->user->id);
        $keranjang->load('details');
        $detailDihapus = $keranjang->details
            ->where('id_paket', $this->layanan1->id_layanan)
            ->first();

        $result = $this->service->removeItem($this->user->id, $detailDihapus->id_detail);

        $this->assertCount(1, $result->details);
        $this->assertDatabaseMissing('detail_keranjangs', ['id_detail' => $detailDihapus->id_detail]);
        $this->assertDatabaseHas('detail_keranjangs', ['id_paket' => $this->layanan2->id_layanan]);
    }

    public function test_removeItem_gagal_jika_id_detail_tidak_ditemukan(): void
    {
        $this->service->getOrCreateCart($this->user->id);

        $this->expectException(\Illuminate\Database\Eloquent\ModelNotFoundException::class);

        $this->service->removeItem($this->user->id, 99999);
    }

    // =========================================================================
    // clearCart()
    // =========================================================================

    public function test_clearCart_menghapus_semua_item_sekaligus(): void
    {
        $this->service->addItem($this->user->id, $this->layanan1->id_layanan, 1);
        $this->service->addItem($this->user->id, $this->layanan2->id_layanan, 2);
        $this->service->addItem($this->user->id, $this->layanan3->id_layanan, 1);

        $this->assertEquals(3, $this->service->getCartItemCount($this->user->id));

        $result = $this->service->clearCart($this->user->id);

        $this->assertCount(0, $result->details);
        $this->assertEquals(0, $this->service->getCartItemCount($this->user->id));
        $this->assertDatabaseHas('keranjangs', [
            'id_user' => $this->user->id,
            'status'  => 'active',
        ]);
    }

    public function test_clearCart_pada_keranjang_kosong_tidak_error(): void
    {
        $this->service->getOrCreateCart($this->user->id);

        $result = $this->service->clearCart($this->user->id);

        $this->assertCount(0, $result->details);
    }

    // =========================================================================
    // getCartSummary()
    // =========================================================================

    public function test_getCartSummary_menghitung_total_item_dan_harga_dengan_benar(): void
    {
        $this->service->addItem($this->user->id, $this->layanan1->id_layanan, 1); // 100.000
        $this->service->addItem($this->user->id, $this->layanan2->id_layanan, 2); // 300.000

        $summary = $this->service->getCartSummary($this->user->id);

        $this->assertArrayHasKey('total_items', $summary);
        $this->assertArrayHasKey('total_harga', $summary);
        $this->assertArrayHasKey('details', $summary);
        $this->assertEquals(2, $summary['total_items']);
        $this->assertEquals(400000.0, $summary['total_harga']); // 100.000 + 300.000
    }

    public function test_getCartSummary_pada_keranjang_kosong(): void
    {
        $summary = $this->service->getCartSummary($this->user->id);

        $this->assertEquals(0, $summary['total_items']);
        $this->assertEquals(0.0, $summary['total_harga']);
        $this->assertCount(0, $summary['details']);
    }

    // =========================================================================
    // isCartEmpty()
    // =========================================================================

    public function test_isCartEmpty_true_jika_keranjang_kosong(): void
    {
        $this->service->getOrCreateCart($this->user->id);

        $this->assertTrue($this->service->isCartEmpty($this->user->id));
    }

    public function test_isCartEmpty_false_jika_ada_item(): void
    {
        $this->service->addItem($this->user->id, $this->layanan1->id_layanan, 1);

        $this->assertFalse($this->service->isCartEmpty($this->user->id));
    }

    // =========================================================================
    // isItemInCart()
    // =========================================================================

    public function test_isItemInCart_true_jika_paket_sudah_ada(): void
    {
        $this->service->addItem($this->user->id, $this->layanan1->id_layanan, 1);

        $this->assertTrue(
            $this->service->isItemInCart($this->user->id, $this->layanan1->id_layanan)
        );
    }

    public function test_isItemInCart_false_jika_paket_belum_ada(): void
    {
        $this->assertFalse(
            $this->service->isItemInCart($this->user->id, $this->layanan2->id_layanan)
        );
    }

    // =========================================================================
    // getCartItemCount() & canAddMoreItems()
    // =========================================================================

    public function test_getCartItemCount_menghitung_unique_paket(): void
    {
        $this->assertEquals(0, $this->service->getCartItemCount($this->user->id));

        $this->service->addItem($this->user->id, $this->layanan1->id_layanan, 5);
        $this->assertEquals(1, $this->service->getCartItemCount($this->user->id));

        $this->service->addItem($this->user->id, $this->layanan2->id_layanan, 1);
        $this->assertEquals(2, $this->service->getCartItemCount($this->user->id));
    }

    public function test_canAddMoreItems_true_jika_belum_penuh(): void
    {
        $this->service->addItem($this->user->id, $this->layanan1->id_layanan, 1);
        $this->service->addItem($this->user->id, $this->layanan2->id_layanan, 1);

        $this->assertTrue($this->service->canAddMoreItems($this->user->id));
    }

    public function test_canAddMoreItems_false_jika_sudah_3_paket(): void
    {
        $this->service->addItem($this->user->id, $this->layanan1->id_layanan, 1);
        $this->service->addItem($this->user->id, $this->layanan2->id_layanan, 1);
        $this->service->addItem($this->user->id, $this->layanan3->id_layanan, 1);

        $this->assertFalse($this->service->canAddMoreItems($this->user->id));
    }

    // =========================================================================
    // Skenario End-to-End
    // =========================================================================

    public function test_alur_lengkap_tambah_update_hapus_dan_summary(): void
    {
        $this->service->addItem($this->user->id, $this->layanan1->id_layanan, 1); // 100.000
        $this->service->addItem($this->user->id, $this->layanan2->id_layanan, 1); // 150.000
        $this->service->addItem($this->user->id, $this->layanan3->id_layanan, 1); // 200.000

        $this->assertEquals(3, $this->service->getCartItemCount($this->user->id));

        $keranjang = $this->service->getOrCreateCart($this->user->id);
        $keranjang->load('details');

        $detailLayanan2 = $keranjang->details
            ->where('id_paket', $this->layanan2->id_layanan)
            ->first();
        $this->service->updateItem($this->user->id, $detailLayanan2->id_detail, 2); // subtotal: 300.000

        $keranjang->refresh()->load('details');
        $detailLayanan3 = $keranjang->details
            ->where('id_paket', $this->layanan3->id_layanan)
            ->first();
        $this->service->removeItem($this->user->id, $detailLayanan3->id_detail);

        $summary = $this->service->getCartSummary($this->user->id);
        $this->assertEquals(2, $summary['total_items']);
        $this->assertEquals(400000.0, $summary['total_harga']); // 100.000 + 300.000
    }

    public function test_keranjang_terisolasi_antar_user(): void
    {
        $userB = User::factory()->create(['email_verified_at' => now()]);
        $userB->assignRole('user');

        $this->service->addItem($this->user->id, $this->layanan1->id_layanan, 3);
        $this->service->addItem($userB->id, $this->layanan2->id_layanan, 1);

        $summaryA = $this->service->getCartSummary($this->user->id);
        $this->assertEquals(1, $summaryA['total_items']);
        $this->assertEquals(300000.0, $summaryA['total_harga']); // 3 × 100.000

        $summaryB = $this->service->getCartSummary($userB->id);
        $this->assertEquals(1, $summaryB['total_items']);
        $this->assertEquals(150000.0, $summaryB['total_harga']); // 1 × 150.000

        $this->assertFalse(
            $this->service->isItemInCart($this->user->id, $this->layanan2->id_layanan)
        );
    }
}


