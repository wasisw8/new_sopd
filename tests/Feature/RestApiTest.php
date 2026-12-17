<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\IdentitasPerusahaan;
use App\Models\Skpd;
use Database\Seeders\SopdDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RestApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(SopdDemoSeeder::class);
    }

    public function test_sanctum_login_dashboard_sptpd_and_billing_h2h_payment(): void
    {
        // 1. Login via API
        $loginRes = $this->postJson('/api/v1/auth/login', [
            'username' => 'admin',
            'password' => 'admin123',
        ])->assertStatus(200)->assertJsonPath('success', true);

        $token = $loginRes->json('data.token');
        $headers = ['Authorization' => "Bearer {$token}"];

        // 2. Dashboard summary & profile
        $this->getJson('/api/v1/auth/me', $headers)->assertStatus(200)->assertJsonPath('data.username', 'admin');
        $this->getJson('/api/v1/dashboard/summary', $headers)->assertStatus(200)->assertJsonStructure([
            'success', 'data' => ['kpis', 'monthly_series', 'by_tax', 'channels'],
        ]);

        // 3. Create SPTPD via REST API
        $wp = IdentitasPerusahaan::firstOrFail();
        $this->postJson('/api/v1/sptpd/RES', [
            'npwpd' => $wp->npwpd_perusahaan,
            'nama_perusahaan' => $wp->nama_perusahaan,
            'tgl_diterima' => date('Y-m-d'),
            'masa_pajak1' => date('Y-m-01'),
            'masa_pajak2' => date('Y-m-t'),
            'omset' => 20000000,
            'tarif' => 10,
        ], $headers)->assertStatus(201)->assertJsonPath('data.jml_bayar', 2000000);

        // 4. Bank H2H Billing Inquiry & Payment
        $unpaidSkpd = Skpd::where('status', 0)->firstOrFail();
        $billing = (string) $unpaidSkpd->id_billing;

        $this->getJson("/api/v1/billing/{$billing}", $headers)
            ->assertStatus(200)
            ->assertJsonPath('data.nomor', $unpaidSkpd->no_skpd);

        $this->postJson("/api/v1/billing/{$billing}/pay", [
            'kode_bank' => 'BPD_KALBAR',
            'no_transaksi' => 'TRX-998877',
            'denda' => 0,
        ], $headers)->assertStatus(201)->assertJsonPath('success', true);

        $this->assertSame(1, (int) $unpaidSkpd->fresh()->status);

        // Re-inquiry after payment should return 409 Conflict
        $this->getJson("/api/v1/billing/{$billing}", $headers)->assertStatus(409);
    }

    public function test_legacy_md5_user_can_authenticate_via_api(): void
    {
        Admin::create([
            'username' => 'api_legacy',
            'nama' => 'API Legacy',
            'password' => md5('pass123'),
            'id_modul' => '1',
            'app' => 1,
        ]);

        $this->postJson('/api/v1/auth/login', [
            'username' => 'api_legacy',
            'password' => 'pass123',
        ])->assertStatus(200)->assertJsonPath('success', true);
    }

    public function test_legacy_pos_tapping_box_endpoints(): void
    {
        $payloadHeader = json_encode([[
            'TransNo' => 'POS-0001',
            'npwpd' => '2.02.0000002.01.0102',
            'nama_restoran' => 'RM Pondok Kapuas',
            'date' => '2026-12-16 12:00:00',
            'Total' => 150000,
        ]]);

        $payloadDetail = json_encode([[
            'TransNo' => 'POS-0001',
            'MenuName' => 'Ikan Bakar Patin',
            'Quantity' => 2,
            'Price' => 75000,
            'Total' => 150000,
        ]]);

        $this->postJson('/api/c_api/insertDataIntoDatabase', ['data' => $payloadHeader])
            ->assertStatus(200)->assertJsonPath('inserted', 1);

        $this->postJson('/api/c_api/insertDataIntoDatabaseDetail', ['data' => $payloadDetail])
            ->assertStatus(200)->assertJsonPath('inserted', 1);

        $this->assertDatabaseHas('postheader', ['TransNo' => 'POS-0001', 'Total' => 150000]);
        $this->assertDatabaseHas('postdetail', ['TransNo' => 'POS-0001', 'MenuName' => 'Ikan Bakar Patin']);
    }
}
