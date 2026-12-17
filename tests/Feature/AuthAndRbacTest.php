<?php

namespace Tests\Feature;

use App\Models\Admin;
use Database\Seeders\SopdDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthAndRbacTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(SopdDemoSeeder::class);
    }

    public function test_guest_is_redirected_to_clarvo_login(): void
    {
        $this->get('/')->assertRedirect('/login');
        $this->get('/login')->assertStatus(200)->assertSee('Clarvo');
    }

    public function test_admin_can_login_with_bcrypt_and_view_dashboard(): void
    {
        $response = $this->post('/login', [
            'username' => 'admin',
            'password' => 'admin123',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticated();
        $this->get('/dashboard')->assertStatus(200)->assertSee('Overview Pendapatan Daerah');
    }

    public function test_legacy_md5_password_login_is_supported(): void
    {
        Admin::create([
            'username' => 'legacy_user',
            'nama' => 'Petugas Legacy MD5',
            'password' => md5('rahasia123'),
            'id_modul' => '1',
            'app' => 1,
        ]);

        $response = $this->post('/login', [
            'username' => 'legacy_user',
            'password' => 'rahasia123',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticated();
    }

    public function test_invalid_password_is_rejected(): void
    {
        $this->post('/login', [
            'username' => 'admin',
            'password' => 'salah-total',
        ])->assertSessionHasErrors('username');

        $this->assertGuest();
    }

    public function test_rbac_blocks_operator_from_master_and_allows_pendataan(): void
    {
        $operator = Admin::where('username', 'operator')->firstOrFail();

        $this->actingAs($operator)->get('/pendataan/sptpd')->assertStatus(200);
        $this->actingAs($operator)->get('/master/kecamatan')->assertStatus(403);
    }

    public function test_user_can_logout(): void
    {
        $admin = Admin::where('username', 'admin')->firstOrFail();
        $this->actingAs($admin)->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }
}
