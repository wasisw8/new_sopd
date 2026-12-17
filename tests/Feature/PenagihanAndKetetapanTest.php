<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\FiskalReklame;
use App\Models\IdentitasPerusahaan;
use App\Models\Skpd;
use App\Models\Sspd;
use App\Models\Stpd;
use App\Models\SuratPaksa;
use App\Models\SuratTegur2;
use Database\Seeders\SopdDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PenagihanAndKetetapanTest extends TestCase
{
    use RefreshDatabase;

    protected Admin $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(SopdDemoSeeder::class);
        $this->admin = Admin::where('username', 'admin')->firstOrFail();
    }

    public function test_stpd_teguran_surat_paksa_and_fiskal_workflow_and_prints(): void
    {
        $unpaidSkpd = Skpd::where('status', 0)->firstOrFail();

        // 1. Issue STPD
        $this->actingAs($this->admin)->post('/penagihan/stpd', [
            'no_skpd' => $unpaidSkpd->no_skpd,
            'tanggal' => date('Y-m-d'),
            'tanggal_tempo' => date('Y-m-d', strtotime('+15 days')),
            'jumlah' => 500000,
        ])->assertRedirect('/penagihan/stpd');

        $stpd = Stpd::orderByDesc('id')->firstOrFail();
        $this->actingAs($this->admin)->get("/penagihan/stpd/{$stpd->id}/print")->assertStatus(200);

        // 2. Issue Surat Teguran level 0..3
        $wp = IdentitasPerusahaan::firstOrFail();
        $this->actingAs($this->admin)->post('/penagihan/teguran/0', [
            'npwpd' => $wp->npwpd_perusahaan,
            'tgl_surat' => date('Y-m-d'),
            'jenis_pajak' => 'Pajak Hotel',
        ])->assertRedirect('/penagihan/teguran?level=0');

        foreach ([1, 2, 3] as $lv) {
            $this->actingAs($this->admin)->post("/penagihan/teguran/{$lv}", [
                'no_skpd' => $unpaidSkpd->no_skpd,
                'tgl_surat' => date('Y-m-d'),
                'denda' => 100000,
            ])->assertRedirect("/penagihan/teguran?level={$lv}");
        }
        $teg = SuratTegur2::orderByDesc('id_surat_tegur')->firstOrFail();
        $this->actingAs($this->admin)->get("/penagihan/teguran/1/{$teg->id_surat_tegur}/print")->assertStatus(200);

        // 3. Issue Surat Paksa
        $this->actingAs($this->admin)->post('/penagihan/surat-paksa', [
            'tanggal' => date('Y-m-d'),
            'no_sk' => $unpaidSkpd->no_skpd,
            'no_surat_tegur' => $teg->no_teguran,
            'penerima' => 'Pimpinan WP',
            'alamat_penerima' => 'Jl. Sudirman Sanggau',
        ])->assertRedirect('/penagihan/surat-paksa');
        $sp = SuratPaksa::orderByDesc('id_surat_paksa')->firstOrFail();
        $this->actingAs($this->admin)->get("/penagihan/surat-paksa/{$sp->id_surat_paksa}/print")->assertStatus(200);

        // 4. Issue Fiskal Reklame
        $sspdRek = Sspd::where('kode_pajak', 'REK')->firstOrFail();
        $this->actingAs($this->admin)->post('/penagihan/fiskal-reklame', [
            'no_sspd' => $sspdRek->no_sspd,
            'ttd' => 'Wellem Suherman, S.H.',
        ])->assertRedirect('/penagihan/fiskal-reklame');
        $fsk = FiskalReklame::orderByDesc('id')->firstOrFail();
        $this->actingAs($this->admin)->get("/penagihan/fiskal-reklame/{$fsk->id}/print")->assertStatus(200);
    }

    public function test_ketetapan_lanjutan_skpdkb_kbt_lb_n(): void
    {
        $wp = IdentitasPerusahaan::firstOrFail();
        foreach (['skpdkb', 'skpdkbt', 'skpdlb', 'skpdn'] as $jenis) {
            $this->actingAs($this->admin)->post("/penagihan/ketetapan/{$jenis}", [
                'npwpd' => $wp->npwpd_perusahaan,
                'tgl' => date('Y-m-d'),
                'tgl_tempo' => date('Y-m-d', strtotime('+30 days')),
                'dasar_pengenaan' => 10000000,
                'setoran' => $jenis === 'skpdlb' ? 12000000 : 8000000,
                'kenaikan' => 500000,
                'denda' => 200000,
            ])->assertRedirect("/penagihan/ketetapan/{$jenis}");

            $this->actingAs($this->admin)->get("/penagihan/ketetapan/{$jenis}")->assertStatus(200);
        }

        $this->assertDatabaseHas('skpdkb', ['npwpd' => $wp->npwpd_perusahaan, 'dasar_pengenaan' => 10000000]);
        $this->assertDatabaseHas('skpdlb', ['npwpd' => $wp->npwpd_perusahaan, 'jumlah_lebih' => 2000000]);
    }
}
