<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class fixBug6cTest extends TestCase
{
    use RefreshDatabase;

    /** 
     * Test case for BUG-6c: Validasi frontend dan handling error API.
     * 
     * Sebelum fix: 
     * - API.js melempar object/plain (throw { status: ..., message: ... })
     * - Ada kemungkinan `src=""` di view Blade yang menyebabkan gambar tidak tampil
     * - Validasi frontend tidak konsisten dengan backend
     * 
     * Sesudah fix:
     * - API.js melempar `new Error()` untuk konsistensi error handling
     * - Semua `src` di view Blade memiliki fallback jika variabel nil
     * - Error handling konsisten antara frontend dan backend
     */

    /** 
     * Test case: API request error melempar Error, bukan plain object
     */
    public function test_api_error_melempar_error(): void
    {
        // Test bahwa struktur error dalam api.js menggunakan Error instance
        // Karena kita tidak bisa memanggil API secara langsung di unit test tanpa server,
        // kita test bahwa kode sumber (source code) sudah benar
        
        $apiFile = file_get_contents('resources/js/api.js');
        
        // Verifikasi bahwa throw menggunakan new Error, bukan object literal
        $this->assertStringNotContainsString('throw {', $apiFile, 
            'API.js seharusnya tidak menggunakan throw object literal');
        
        $this->assertStringContainsString('throw new Error', $apiFile,
            'API.js seharusnya menggunakan throw new Error');
    }

    /** 
     * Test case: Tidak ada src="" kosong di view Blade publik
     */
    public function test_view_blade_tidak_ada_src_kosong(): void
    {
        // Baca semua file view Blade
        $views = glob('resources/views/**/*.blade.php', GLOB_BRACE);
        
        $issues = [];
        
        foreach ($views as $view) {
            $content = file_get_contents($view);
            
            // Cari pattern src="" yang mungkin kosong (tanpa nilai dinamis)
            // Pattern ini mencari src yang hanya berisi tanda kutip kosong
            if (preg_match('/<[^>]*src="([^"]*)"[^>]*>/', $content, $matches)) {
                $srcValue = $matches[1];
                // Cek apakah src value kosong atau hanya whitespace
                if (trim($srcValue) === '') {
                    $issues[] = $view . ': ada src="" kosong';
                }
            }
        }
        
        $this->assertEmpty($issues, 'Tidak boleh ada src="" kosong di view: ' . implode(', ', $issues));
    }

    /** 
     * Test case: Semua img tag memiliki atribut alt yang valid
     */
    public function test_view_blade_img_have_alt(): void
    {
        $views = glob('resources/views/**/*.blade.php', GLOB_BRACE);
        
        $issues = [];
        
        foreach ($views as $view) {
            $content = file_get_contents($view);
            
            // Cari semua tag img dan cek apakah ada atribut alt
            if (preg_match_all('/<img[^>]+>/i', $content, $matches)) {
                foreach ($matches[0] as $imgTag) {
                    if (strpos($imgTag, 'alt=') === false && strpos($imgTag, 'alt="' ) === false) {
                        // Skip img tag yang memiliki :src (Vue.js binding)
                        if (strpos($imgTag, ':src') === false) {
                            $issues[] = $view . ': img tanpa atribut alt';
                        }
                    }
                }
            }
        }
        
        $this->assertEmpty($issues, 'Tidak boleh ada img tanpa atribut alt: ' . implode(', ', $issues));
    }
}