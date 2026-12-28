<?php

namespace Tests\Feature;

use App\Models\Pesanan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RetestBug08Test extends TestCase
{
    use RefreshDatabase;

    public function test_pagination_daftar_pesanan_mempertahankan_filter_status(): void
    {
        $this->seed(\Database\Seeders\RolesTableSeeder::class);

        $user = User::factory()->create([
            'email' => 'pagination08@example.com',
            'email_verified_at' => now(),
        ]);
        $user->assignRole('user');

        for ($i = 1; $i <= 12; $i++) {
            Pesanan::create([
                'id_user' => $user->id,
                'kode_pesanan' => 'PSN-08-' . $i,
                'tanggal_pesan' => now()->subDays($i),
                'status' => Pesanan::STATUS_DIKONFIRMASI,
                'total_harga' => 100000,
            ]);
        }

        $response = $this->actingAs($user)->get(route('pesanan.index', [
            'status' => 'berjalan',
            'page' => 2,
        ]));

        $response->assertOk();
        $response->assertSee('PSN-08-1');

        $html = $response->getContent();
        $this->assertMatchesRegularExpression(
            '/(?:status=berjalan(?:&amp;|&)page=1|page=1(?:&amp;|&)status=berjalan)/',
            $html
        );
    }
}
