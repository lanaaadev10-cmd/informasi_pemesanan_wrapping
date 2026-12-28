<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RetestBug04Test extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RolesTableSeeder::class);
    }

    private function buatUser(string $role, string $email): User
    {
        $user = User::factory()->create([
            'email' => $email,
            'password' => bcrypt('password'),
            'email_verified_at' => now(),
        ]);
        $user->assignRole($role);

        return $user;
    }

    public function test_admin_login_via_login_diarahkan_ke_admin_tanpa_403(): void
    {
        $admin = $this->buatUser('admin', 'admin04@example.com');

        $response = $this->post('/login', [
            'email' => $admin->email,
            'password' => 'password',
        ]);

        $response->assertRedirect('/admin');
        $this->assertAuthenticatedAs($admin);
    }

    public function test_admin_dengan_intended_dashboard_tetap_diarahkan_ke_admin(): void
    {
        $admin = $this->buatUser('admin', 'admin04b@example.com');

        $this->withSession(['url.intended' => url('/dashboard')])
            ->post('/login', [
                'email' => $admin->email,
                'password' => 'password',
            ])
            ->assertRedirect('/admin');
    }

    public function test_admin_dengan_intended_admin_tetap_ke_url_admin(): void
    {
        $admin = $this->buatUser('admin', 'admin04c@example.com');

        $this->withSession(['url.intended' => url('/admin/laporan')])
            ->post('/login', [
                'email' => $admin->email,
                'password' => 'password',
            ])
            ->assertRedirect(url('/admin/laporan'));
    }

    public function test_pelanggan_login_tetap_diarahkan_ke_dashboard(): void
    {
        $user = $this->buatUser('user', 'user04@example.com');

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_admin_akses_langsung_dashboard_tetap_403(): void
    {
        $admin = $this->buatUser('admin', 'admin04d@example.com');

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertForbidden();
    }
}
