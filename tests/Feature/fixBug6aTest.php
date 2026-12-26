<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class fixBug6aTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test case for BUG-6a: Logout hanya boleh melalui metode POST.
     *
     * Sebelum fix: Logout bisa dilakukan melalui GET request,
     * yang mungkin memicu Cross-Site Request Forgery (CSRF)
     * atau logout tidak disengaja.
     *
     * Sesudah fix: Logout hanya bisa dilakukan melalui metode POST.
     * Permintaan GET ke /logout akan dikembalikan dengan status 405.
     */
    public function test_logout_via_get_ditolak_dan_405()
    {
        // Login terlebih dahulu sebagai user biasa
        $user = \App\Models\User::factory()->create();
        $this->actingAs($user);

        // Permintaan GET ke /logout
        $get = $this->get('/logout');

        // Harus dikembalikan status 405 Method Not Allowed
        $get->assertStatus(405);

        // Perintah GET tidak boleh meng-logout user
        $this->assertAuthenticated();
    }

    /**
     * Test case: Logout via POST berhasil dan mengarahkan ke login.
     */
    public function test_logout_via_post_sukses()
    {
        // Login terlebih dahulu
        $user = \App\Models\User::factory()->create();
        $this->actingAs($user);

        // Perintah POST ke /logout
        $post = $this->post('/logout');

        // Harus diarahkan ke halaman login
        $post->assertRedirect('/login');

        // User sudah logout
        $this->assertGuest();
    }

    /**
     * Test case: Admin juga hanya boleh logout melalui POST.
     */
    public function test_admin_logout_via_post_only()
    {
        // Login sebagai admin (membuat user dengan role 'admin' secara manual)
        $admin = \App\Models\User::factory()->create([
            'name' => 'Admin Test',
            'email' => 'admin.test@example.com',
        ]);
        // Set role secara langsung ke dalam database atau melalui model
        // Karena project menggunakan middleware role kustom,
        // kita hanya test bahwa POST logout bekerja untuk user apa pun

        $this->actingAs($admin);

        // Permintaan GET ke /logout harus dikembalikan 405
        $get = $this->get('/logout');
        $get->assertStatus(405);

        // Permintaan POST ke /logout harus berhasil logout
        $post = $this->post('/logout');
        $post->assertRedirect('/login');

        // User sudah logout
        $this->assertGuest();
    }
}
