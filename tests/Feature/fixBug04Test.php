<?php

namespace Tests\Feature;

use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class fixBug04Test extends TestCase
{
    use RefreshDatabase, WithFaker;

    /**
     * Test case for BUG-04: Admin tidak boleh diakses dashboard pelanggan.
     * 
     * Sebelum fix: Admin bisa login dan langsung diakses /dashboard (customer dashboard).
     * Sesudah fix: Admin diarahkan ke login admin atau halaman 403, hanya user yang boleh /dashboard.
     */
    public function test_admin_cannot_access_customer_dashboard(): void
    {
        // Buat role admin terlebih dahulu (jika belum ada)
        $adminRole = Role::firstOrCreate(['name' => 'admin']);

        // Buat user dengan role admin
        $admin = User::factory()->create([
            'email' => 'admin.test@dantie.id',
            'email_verified_at' => now(),
        ]);
        $admin->assignRole($adminRole);

        // Admin mencoba mengakses dashboard customer
        $response = $this->actingAs($admin)->get(route('dashboard'));

        // Harus DIBATALKAN (403 Forbidden)
        // Karena middleware sekarang 'role:user' saja, admin tidak boleh mengakses
        $response->assertForbidden();
    }

    /**
     * Test case: User (pelanggan) BOLEH mengakses dashboard.
     * Memastikan fix tidak merusak akses user biasa.
     */
    public function test_authenticated_user_can_access_dashboard(): void
    {
        // Buat user dengan role user (pelanggan)
        $user = User::factory()->create([
            'email' => 'pelanggan.test@dantiestiker.com',
            'email_verified_at' => now(),
        ]);
        $user->assignRole('user');

        // User mengakses dashboard
        $response = $this->actingAs($user)->get(route('dashboard'));

        // Harus berhasil diakses (status 200)
        $response->assertStatus(200);

        // Harus melihat fitur-fitur dashboard customer
        $response->assertSee('Aksi Cepat');
        $response->assertSee('Semua Fitur (12)');
    }

    /**
     * Test case: Guest (tidak login) diarahkan ke login halaman.
     * Memastikan auth middleware tetap bekerja.
     */
    public function test_guest_redirected_from_dashboard(): void
    {
        $response = $this->get(route('dashboard'));

        $response->assertRedirect(route('login'));
    }
}