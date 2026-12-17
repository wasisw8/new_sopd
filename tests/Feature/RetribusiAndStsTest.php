<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Hsts;
use App\Models\IdentitasPerusahaan;
use App\Models\Skrd;
use App\Models\Sptrd;
use App\Models\Sspd;
use App\Models\Ssrd;
use Database\Seeders\SopdDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RetribusiAndStsTest extends TestCase
{
    use RefreshDatabase;

    protected Admin $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(SopdDemoSeeder::class);
        $this->admin = Admin::where('username', 'admin')->firstOrFail();
    }

    public function test_retribusi_end_to_end_sptrd_skrd_ssrd_and_void(): void
    {
        $wp = IdentitasPerusahaan::firstOrFail();

        // 1. SPTRD
        $this->actingAs($this->admin)->post('/retribusi/sptrd', [
            'npwpd' => $wp->npwpd_perusahaan,
            'tanggal' => date('Y-m-d'),
            'jumlah' => 250000,
        ])->assertRedirect('/retribusi/sptrd');

        $sptrd = Sptrd::orderByDesc('id')->firstOrFail();

        // 2. SKRD from SPTRD
        $this->actingAs($this->admin)->post('/retribusi/skrd', [
            'no_sptrd' => $sptrd->no_sptrd,
            'npwpd' => $wp->npwpd_perusahaan,
            'tgl' => date('Y-m-d'),
            'tgl_jth_tempo' => date('Y-m-d', strtotime('+30 days')),
            'lokasi_pasar' => 'PSR-01',
            'jumlah' => 250000,
        ])->assertRedirect('/retribusi/skrd');

        $skrd = Skrd::where('no_sptrd', $sptrd->no_sptrd)->firstOrFail();
        $this->assertSame(1, (int) $sptrd->fresh()->status);
        $this->actingAs($this->admin)->get("/retribusi/skrd/{$skrd->id}/print")->assertStatus(200);

        // 3. SSRD Payment
        $this->actingAs($this->admin)->post('/retribusi/ssrd', [
            'nomor' => $skrd->no_skrd,
            'pembayaran' => '1',
            'tanggal' => date('Y-m-d'),
            'ketetapan' => 250000,
            'denda' => 0,
            'setoran' => 250000,
        ])->assertRedirect('/retribusi/ssrd');

        $ssrd = Ssrd::where('nomor', $skrd->no_skrd)->firstOrFail();
        $this->assertSame(1, (int) $skrd->fresh()->status);
        $this->actingAs($this->admin)->get("/retribusi/ssrd/{$ssrd->id}/print")->assertStatus(200);

        // 4. Void SSRD reverts SKRD status back to 0
        $this->actingAs($this->admin)->delete("/retribusi/ssrd/{$ssrd->id}")->assertRedirect('/retribusi/ssrd');
        $this->assertSame(0, (int) $skrd->fresh()->status);
    }

    public function test_rka_and_sts_bend17_creation_and_print(): void
    {
        $this->actingAs($this->admin)->post('/realisasi/anggaran', [
            'no_trdrka' => 'RKA-TEST-01',
            'kd_kegiatan' => '4.04.01.09',
            'nm_kegiatan' => 'Intensifikasi Pajak Daerah',
            'kd_rek5' => '4.1.1.02',
            'nm_rek5' => 'Pajak Restoran',
            'nilai' => 500000000,
        ])->assertRedirect('/realisasi/anggaran');

        $sspdIds = Sspd::limit(2)->pluck('id')->all();
        $this->actingAs($this->admin)->post('/realisasi/sts', [
            'tglsts' => date('Y-m-d'),
            'bank' => 'BPD KALBAR',
            'norek' => '1001.002345.01',
            'sspd_ids' => $sspdIds,
        ])->assertRedirect('/realisasi/sts');

        $sts = Hsts::orderByDesc('tglsts')->firstOrFail();
        $this->actingAs($this->admin)->get('/realisasi/sts/print?nosts=' . urlencode($sts->nosts))->assertStatus(200);
    }
}
