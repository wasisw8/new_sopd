<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\IdentitasPerusahaan;
use App\Models\NotaHitung;
use App\Models\Pengukuhan;
use App\Models\Register;
use App\Models\Skpd;
use App\Models\Sptpd;
use App\Models\Sspd;
use Database\Seeders\SopdDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaxWorkflowEndToEndTest extends TestCase
{
    use RefreshDatabase;

    protected Admin $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(SopdDemoSeeder::class);
        $this->admin = Admin::where('username', 'admin')->firstOrFail();
    }

    public function test_complete_sopd_lifecycle_from_register_to_sspd_payment(): void
    {
        // 1. Register new WP
        $this->actingAs($this->admin)
            ->post('/pendaftaran/register', [
                'nama_perusahaan' => 'Hotel Sanggau Jaya',
                'alamat_perusahaan' => 'Jl. Ahmad Yani No. 100',
                'kecamatan' => '01',
                'kelurahan' => '0101',
                'nama_pemilik' => 'Budi Hartono',
                'alamat_pemilik' => 'Jl. Ahmad Yani No. 100',
                'jenis_pajak' => 1,
                'perkiraan_omset' => 50000000,
            ])
            ->assertRedirect('/pendaftaran/register');

        $reg = Register::where('nama_perusahaan', 'Hotel Sanggau Jaya')->firstOrFail();

        // 2. Approve Register -> auto creates Pemilik & Perusahaan NPWPD
        $this->actingAs($this->admin)
            ->post("/pendaftaran/register/{$reg->id}/approve")
            ->assertRedirect('/pendaftaran/perusahaan');

        $this->assertDatabaseHas('register', ['id' => $reg->id, 'status_laporan' => 'APPROVED']);
        $wp = IdentitasPerusahaan::where('nama_perusahaan', 'Hotel Sanggau Jaya')->firstOrFail();

        // 3. Pengukuhan + Print
        $this->actingAs($this->admin)
            ->post('/pendaftaran/pengukuhan', [
                'npwpd' => $wp->npwpd_perusahaan,
                'kewajiban' => 'Wajib lapor SPTPD Hotel tiap bulan',
            ])
            ->assertRedirect('/pendaftaran/pengukuhan');
        $ukuh = Pengukuhan::where('npwpd', $wp->npwpd_perusahaan)->firstOrFail();
        $this->actingAs($this->admin)->get("/pendaftaran/pengukuhan/{$ukuh->id}/print")->assertStatus(200);

        // 4. Input SPTPD Hotel
        $this->actingAs($this->admin)
            ->post('/pendataan/sptpd/HTL', [
                'npwpd' => $wp->npwpd_perusahaan,
                'nama_perusahaan' => $wp->nama_perusahaan,
                'alamat' => $wp->alamat_perusahaan,
                'kd_rek' => '4.1.1.01.07',
                'tgl_diterima' => date('Y-m-d'),
                'masa_pajak1' => date('Y-m-01'),
                'masa_pajak2' => date('Y-m-t'),
                'omset' => 45000000,
                'tarif' => 10,
            ])
            ->assertRedirect('/pendataan/sptpd/HTL');

        $sptpd = Sptpd::where('npwpd', $wp->npwpd_perusahaan)->firstOrFail();
        $this->assertSame('4500000', (string) $sptpd->jumlah);

        // 5. Create Nota Hitung
        $this->actingAs($this->admin)
            ->post('/penetapan/nota-hitung', [
                'sptpd' => $sptpd->no_sptpd,
                'tgl' => date('Y-m-d'),
                'tgl_tempo' => date('Y-m-d', strtotime('+30 days')),
                'dp' => 45000000,
                'tarif' => 10,
                'denda' => 0,
            ])
            ->assertRedirect('/penetapan/nota-hitung');

        $nota = NotaHitung::where('sptpd', $sptpd->no_sptpd)->firstOrFail();
        $this->assertSame(1, (int) $sptpd->fresh()->status);

        // 6. Issue SKPD + Print
        $this->actingAs($this->admin)
            ->post('/penetapan/skpd', [
                'nota_hitung' => $nota->no_nota,
                'tgl' => date('Y-m-d'),
                'tgl_jth_tempo' => date('Y-m-d', strtotime('+30 days')),
                'id_ttd' => '1',
            ])
            ->assertRedirect('/penetapan/skpd');

        $skpd = Skpd::where('nota_hitung', $nota->no_nota)->firstOrFail();
        $this->assertNotEmpty($skpd->id_billing);
        $this->assertSame(1, (int) $nota->fresh()->status);
        $this->actingAs($this->admin)->get("/penetapan/skpd/{$skpd->id}/print")->assertStatus(200);

        // 7. Record SSPD Payment + Print
        $this->actingAs($this->admin)
            ->post('/pembayaran/sspd', [
                'nomor' => $skpd->no_skpd,
                'pembayaran' => '1',
                'tanggal' => date('Y-m-d'),
                'ketetapan' => 4500000,
                'denda' => 0,
                'setoran' => 4500000,
            ])
            ->assertRedirect('/pembayaran/sspd');

        $sspd = Sspd::where('nomor', $skpd->no_skpd)->firstOrFail();
        $this->assertSame(1, (int) $skpd->fresh()->status);
        $this->assertDatabaseHas('pembayaran', ['no_sspd' => $sspd->no_sspd, 'jumlah' => 4500000]);
        $this->actingAs($this->admin)->get("/pembayaran/sspd/{$sspd->id}/print")->assertStatus(200);
    }

    public function test_all_nine_sptpd_types_can_be_created(): void
    {
        $wp = IdentitasPerusahaan::firstOrFail();
        foreach (['HTL', 'RES', 'HIB', 'REK', 'LIS', 'GAL', 'PKR', 'AIR', 'WLT'] as $kode) {
            $this->actingAs($this->admin)
                ->post("/pendataan/sptpd/{$kode}", [
                    'npwpd' => $wp->npwpd_perusahaan,
                    'nama_perusahaan' => $wp->nama_perusahaan,
                    'alamat' => $wp->alamat_perusahaan,
                    'tgl_diterima' => date('Y-m-d'),
                    'masa_pajak1' => date('Y-m-01'),
                    'masa_pajak2' => date('Y-m-t'),
                    'omset' => 10000000,
                    'tarif' => 10,
                ])
                ->assertRedirect("/pendataan/sptpd/{$kode}");
        }

        $this->assertSame(9 + 8, Sptpd::count());
    }
}
