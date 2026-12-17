<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Skpd;
use App\Models\Skrd;
use App\Services\ReportService;
use Database\Seeders\SopdDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportsAndPhase2ApiTest extends TestCase
{
    use RefreshDatabase;

    protected Admin $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(SopdDemoSeeder::class);
        $this->admin = Admin::where('username', 'admin')->firstOrFail();
    }

    public function test_all_eight_reports_render_print_and_export_csv(): void
    {
        $this->actingAs($this->admin)->get('/laporan')->assertStatus(200);

        foreach (array_keys(ReportService::CATALOG) as $slug) {
            $this->actingAs($this->admin)->get("/laporan/{$slug}")->assertStatus(200);
            $this->actingAs($this->admin)->get("/laporan/{$slug}/print")->assertStatus(200);
            $csvRes = $this->actingAs($this->admin)->get("/laporan/{$slug}/export");
            $csvRes->assertStatus(200);
            $this->assertStringContainsString('text/csv', (string) $csvRes->headers->get('Content-Type'));
        }
    }

    public function test_phase2_sanctum_rest_api_endpoints(): void
    {
        $token = $this->postJson('/api/v1/auth/login', [
            'username' => 'admin',
            'password' => 'admin123',
        ])->assertStatus(200)->json('data.token');

        $headers = ['Authorization' => "Bearer {$token}"];

        // STPD API
        $skpd = Skpd::where('status', 0)->firstOrFail();
        $this->postJson('/api/v1/stpd', ['no_skpd' => $skpd->no_skpd], $headers)
            ->assertStatus(201)->assertJsonPath('success', true);
        $this->getJson('/api/v1/stpd', $headers)->assertStatus(200);

        // Retribusi API
        $skrd = $this->postJson('/api/v1/retribusi/skrd', [
            'npwpd' => $skpd->npwpd,
            'jumlah' => 175000,
        ], $headers)->assertStatus(201)->json('data');

        $this->postJson('/api/v1/retribusi/ssrd', ['nomor' => $skrd['no_skrd']], $headers)
            ->assertStatus(201)->assertJsonPath('data.total_setoran', 175000);

        // STS & Laporan API
        $this->postJson('/api/v1/realisasi/sts', ['jumlah' => 1000000, 'uraian' => 'API STS'], $headers)
            ->assertStatus(201)->assertJsonPath('success', true);
        $this->getJson('/api/v1/laporan/target-realisasi', $headers)
            ->assertStatus(200)->assertJsonPath('success', true);
    }
}
