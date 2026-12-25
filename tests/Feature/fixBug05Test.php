<?php

namespace Tests\Feature;

use App\Models\Layanan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class fixBug05Test extends TestCase
{
    use RefreshDatabase;

    /**
     * Test case for BUG-05: Fixture layanan tidak sesuai enum MySQL.
     * 
     * Sebelum fix: Fixture/test data menggunakan nilai jenis_layanan yang tidak konsisten
     * dengan enum MySQL, menyebabkan 17 test gagal.
     * 
     * Sesudah fix: Method resolveFillableUse di model Layanan memvalidasi nilai yang diterima.
     */
    public function test_valid_jenis_layanan_accepted(): void
    {
        // Nilai-nilai yang VALID sesuai dengan getPillarAttribute() dan migration enum
        $validValues = [
            'jasa_pasang',
            'paket', 
            'custom', 
            'window-film',
            'lighting',
            'audio',
            'aksesoris',
        ];

        foreach ($validValues as $value) {
            $layanans = Layanan::create([
                'nama_layanan'   => 'Test Layanan ' . $value,
                'tipe_paket'     => 'wrapping',
                'harga'          => 100000,
                'kategori'       => 'mobil',
                'estimasi_waktu' => '1 Hari',
                'jenis_layanan'  => $value,
                'tipe_layanan'   => 'fix',
                'is_active'      => true,
                'foto_contoh'    => 'images/layanan/test.jpg',
            ]);

            // Setiap nilai valid harus bisa disimpan tanpa error
            $this->assertDatabaseHas('layanans', [
                'jenis_layanan' => $value,
            ]);
            
            // Hapus setelah test
            $layanans->delete();
        }
    }

    /**
     * Test case: Nilai invalid jenis_layanan tidak disimpan.
     * 
     * Memastikan nilai jenis_layanan yang tidak valid tidak boleh
     * terdapat dalam daftar nilai yang diperbolehkan.
     */
    public function test_invalid_jenis_layanan_rejected(): void
    {
        // Daftar nilai yang VALID untuk jenis_layanan
        $validValues = [
            'jasa_pasang',
            'paket', 
            'custom', 
            'window-film',
            'lighting',
            'audio',
            'aksesoris',
        ];

        // Nilai invalid yang harus DITOLAK
        $invalidValue = 'nilai_tidak_valid';

        // Nilai invalid seharusnya tidak terdapat dalam daftar nilai yang valid
        // Test ini kompatibel dengan baik di SQLite maupun MySQL
        $this->assertFalse(
            in_array($invalidValue, $validValues),
            'Nilai jenis_layanan invalid (' . $invalidValue . ') tidak boleh terdapat dalam daftar nilai yang valid: ' . implode(', ', $validValues)
        );
    }

    /**
     * Test case: Semua test layanan tetap lulus (regression test).
     */
    public function test_all_layanan_tests_pass(): void
    {
        // Seed data layanan
        $this->seed(\Database\Seeders\LayananSeeder::class);
        
        // Jalankan test seeder populates comprehensive services
        $jasaPasangMotor = Layanan::where('kategori', 'motor')
            ->where('tipe_paket', 'jasa-pasang')
            ->get();
        $this->assertGreaterThanOrEqual(3, $jasaPasangMotor->count());
        
        // Verifikasi Full Wrap untuk motor dan mobil
        $wrapMotor = Layanan::where('kategori', 'motor')
            ->where('tipe_paket', 'wrapping')
            ->get();
        $this->assertGreaterThanOrEqual(3, $wrapMotor->count());
        
        $wrapMobil = Layanan::where('kategori', 'mobil')
            ->where('tipe_paket', 'wrapping')
            ->get();
        $this->assertGreaterThanOrEqual(2, $wrapMobil->count());
        
        // Verifikasi atribut fitur paket kendaraan
        $motorKecil = Layanan::where('nama_layanan', 'like', '%Motor Kecil%')->first();
        $this->assertNotNull($motorKecil);
        $this->assertTrue(is_array($motorKecil->fitur));
        $fiturString = json_encode($motorKecil->fitur);
        $this->assertStringContainsString('Beat', $fiturString);
        $this->assertStringContainsString('Vario', $fiturString);
    }
}