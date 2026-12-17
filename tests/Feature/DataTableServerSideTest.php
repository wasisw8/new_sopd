<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\IdentitasPerusahaan;
use Database\Seeders\SopdDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DataTableServerSideTest extends TestCase
{
    use RefreshDatabase;

    private Admin $admin;
    private Admin $operator;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(SopdDemoSeeder::class);
        $this->admin = Admin::where('username', 'admin')->firstOrFail();
        $this->operator = Admin::where('username', 'operator')->firstOrFail();
    }

    public function test_core_datatable_endpoints_return_valid_serverside_json_structure(): void
    {
        $entities = [
            'register',
            'pemilik',
            'perusahaan',
            'pengukuhan',
            'sptpd',
            'sptpd-htl',
            'sptpd-res',
            'nota-hitung',
            'skpd',
            'sspd',
            'stpd',
            'skpdkb',
            'skpdkbt',
            'skpdlb',
            'skpdn',
            'teguran?level=0',
            'teguran?level=1',
            'surat-paksa',
            'fiskal-reklame',
            'sptrd',
            'skrd',
            'ssrd',
            'anggaran',
            'sts',
            'users',
            'master-kecamatan',
            'master-rekening',
        ];

        foreach ($entities as $entity) {
            $res = $this->actingAs($this->admin)->getJson("/datatable/{$entity}");
            $res->assertOk()
                ->assertJsonStructure([
                    'draw',
                    'page',
                    'perPage',
                    'from',
                    'to',
                    'hasMore',
                    'isFiltered',
                    'recordsTotal',
                    'elapsedMs',
                    'data',
                ]);
        }
    }

    public function test_pagination_peek_has_more_and_per_page_clamping(): void
    {
        // Seed 25 extra Wajib Pajak rows to guarantee > 1 page
        for ($i = 1; $i <= 25; $i++) {
            IdentitasPerusahaan::create([
                'npwpd_perusahaan' => sprintf('P.1.999%04d.01.01', $i),
                'nama_perusahaan' => sprintf('Hotel Uji ServerSide %02d', $i),
                'alamat_perusahaan' => 'Jl. Jenderal Sudirman Sanggau',
                'status_aktip' => 'AKTIF',
            ]);
        }

        // Page 1 with per_page=10 => 10 rows and hasMore=true
        $page1 = $this->actingAs($this->admin)->getJson('/datatable/perusahaan?page=1&per_page=10&draw=3');
        $page1->assertOk()
            ->assertJsonPath('draw', 3)
            ->assertJsonPath('page', 1)
            ->assertJsonPath('perPage', 10)
            ->assertJsonPath('from', 1)
            ->assertJsonPath('to', 10)
            ->assertJsonPath('hasMore', true);
        $this->assertCount(10, $page1->json('data'));

        // Page 2 => offset 10
        $page2 = $this->actingAs($this->admin)->getJson('/datatable/perusahaan?page=2&per_page=10');
        $page2->assertOk()
            ->assertJsonPath('page', 2)
            ->assertJsonPath('from', 11)
            ->assertJsonPath('to', 20);
        $this->assertNotEquals($page1->json('data.0.id'), $page2->json('data.0.id'));

        // Clamping: per_page=500 must clamp to 100, per_page=1 must clamp to 10
        $this->actingAs($this->admin)->getJson('/datatable/perusahaan?per_page=500')
            ->assertJsonPath('perPage', 100);
        $this->actingAs($this->admin)->getJson('/datatable/perusahaan?per_page=1')
            ->assertJsonPath('perPage', 10);
    }

    public function test_search_smart_prefix_and_sorting_and_filters(): void
    {
        IdentitasPerusahaan::create([
            'npwpd_perusahaan' => 'P.1.8880001.01.01',
            'nama_perusahaan' => 'AAA Grand Kapuas Hotel',
            'alamat_perusahaan' => 'Jl. Ahmad Yani',
            'status_aktip' => 'AKTIF',
        ]);
        IdentitasPerusahaan::create([
            'npwpd_perusahaan' => 'P.1.8880002.01.01',
            'nama_perusahaan' => 'ZZZ Nonaktif Resto',
            'alamat_perusahaan' => 'Jl. Merdeka',
            'status_aktip' => 'NONAKTIF',
        ]);

        // Prefix search on NPWPD code
        $prefix = $this->actingAs($this->admin)
            ->getJson('/datatable/perusahaan?q=P.1.8880001&search_mode=prefix');
        $prefix->assertOk()
            ->assertJsonPath('isFiltered', true)
            ->assertJsonPath('recordsFiltered', null);
        $this->assertCount(1, $prefix->json('data'));
        $this->assertSame('P.1.8880001.01.01', $prefix->json('data.0.npwpd_perusahaan'));

        // Status filter
        $nonaktif = $this->actingAs($this->admin)
            ->getJson('/datatable/perusahaan?status=NONAKTIF');
        $nonaktif->assertOk()->assertJsonPath('isFiltered', true);
        foreach ($nonaktif->json('data') as $row) {
            $this->assertSame('NONAKTIF', $row['status_aktip']);
        }

        // Sorting asc vs desc on nama_perusahaan
        $asc = $this->actingAs($this->admin)
            ->getJson('/datatable/perusahaan?sort=nama_perusahaan&dir=asc&per_page=100');
        $desc = $this->actingAs($this->admin)
            ->getJson('/datatable/perusahaan?sort=nama_perusahaan&dir=desc&per_page=100');
        $asc->assertOk();
        $desc->assertOk();
        $this->assertSame('AAA Grand Kapuas Hotel', $asc->json('data.0.nama_perusahaan'));
        $this->assertSame('ZZZ Nonaktif Resto', $desc->json('data.0.nama_perusahaan'));

        // SSPD channel filter & SKPD status filter & SPTPD kode filter
        $this->actingAs($this->admin)->getJson('/datatable/sspd?channel=2')->assertOk()->assertJsonPath('isFiltered', true);
        $this->actingAs($this->admin)->getJson('/datatable/skpd?status=0')->assertOk()->assertJsonPath('isFiltered', true);
        $this->actingAs($this->admin)->getJson('/datatable/sptpd?kode=HTL')->assertOk()->assertJsonPath('isFiltered', true);
    }

    public function test_lookup_autocomplete_and_rbac_enforcement(): void
    {
        // Fast autocomplete lookups
        foreach (['wp', 'pemilik', 'sptpd', 'skpd'] as $type) {
            $this->actingAs($this->admin)
                ->getJson("/datatable/lookup/{$type}?q=a")
                ->assertOk()
                ->assertJsonStructure(['items']);
        }

        // Operator cannot access Master Data (perm B) or Users (perm B)
        $this->actingAs($this->operator)
            ->getJson('/datatable/master-kecamatan')
            ->assertForbidden();

        $this->actingAs($this->operator)
            ->getJson('/datatable/users')
            ->assertForbidden();

        // Operator CAN access Pendaftaran (perm C)
        $this->actingAs($this->operator)
            ->getJson('/datatable/perusahaan')
            ->assertOk();

        // Guest unauthorized after logout
        auth()->logout();
        $this->getJson('/datatable/perusahaan')->assertUnauthorized();
    }

    public function test_keyset_cursor_pagination_and_http_optimization_headers(): void
    {
        for ($i = 1; $i <= 25; $i++) {
            IdentitasPerusahaan::create([
                'npwpd_perusahaan' => sprintf('P.1.777%04d.01.01', $i),
                'nama_perusahaan' => sprintf('Usaha Keyset %02d', $i),
                'alamat_perusahaan' => 'Jl. Keyset Sanggau',
                'status_aktip' => 'AKTIF',
            ]);
        }

        // Page 1 returns nextCursor & X-Response-Time-Ms header
        $p1 = $this->actingAs($this->admin)->getJson('/datatable/perusahaan?page=1&per_page=10');
        $p1->assertOk()
            ->assertHeader('X-Response-Time-Ms')
            ->assertJsonPath('hasMore', true)
            ->assertJsonPath('paginationMode', 'offset');

        $cursor = $p1->json('nextCursor');
        $this->assertNotNull($cursor);

        // Page 2 using keyset cursor returns strictly smaller IDs in O(log N) keyset mode
        $p2 = $this->actingAs($this->admin)->getJson("/datatable/perusahaan?page=2&per_page=10&cursor={$cursor}");
        $p2->assertOk()
            ->assertJsonPath('paginationMode', 'keyset')
            ->assertJsonPath('page', 2);

        $p1Ids = array_column($p1->json('data'), 'id');
        $p2Ids = array_column($p2->json('data'), 'id');
        $this->assertCount(10, $p2Ids);
        $this->assertEmpty(array_intersect($p1Ids, $p2Ids));
        $this->assertLessThan(min($p1Ids), max($p2Ids));

        // Streamed CSV report download works with O(1) memory
        $csvRes = $this->actingAs($this->admin)->get('/laporan/realisasi-pajak/export');
        $csvRes->assertOk();
        $this->assertStringContainsString('text/csv', (string) $csvRes->headers->get('Content-Type'));
    }

    public function test_sptpd_edit_always_preselects_npwpd_outside_top_100_companies(): void
    {
        $oldWp = IdentitasPerusahaan::create([
            'npwpd_perusahaan' => '5.05.0000123.09.01',
            'nama_perusahaan' => 'PT. SEDJAHTERA INDO AGRO',
            'alamat_perusahaan' => 'DSN. SEDOYA, DESA HIBUN, KECAMATAN PARINDU',
            'status_aktip' => 'AKTIF',
        ]);

        // Create 105 newer companies so $oldWp falls outside limit(100)
        for ($i = 1; $i <= 105; $i++) {
            IdentitasPerusahaan::create([
                'npwpd_perusahaan' => sprintf('5.05.999%04d.01.01', $i),
                'nama_perusahaan' => "WP Baru {$i}",
                'alamat_perusahaan' => 'Sanggau',
                'status_aktip' => 'AKTIF',
            ]);
        }

        // Create SPTPD Listrik for the older WP
        $this->actingAs($this->admin)->post('/pendataan/sptpd/LIS', [
            'npwpd' => $oldWp->npwpd_perusahaan,
            'nama_perusahaan' => $oldWp->nama_perusahaan,
            'alamat' => $oldWp->alamat_perusahaan,
            'tgl_diterima' => '2025-10-10',
            'masa_pajak1' => '2025-09-01',
            'masa_pajak2' => '2025-09-30',
            'pemakaian' => 70584,
            'tarif_kwh' => 892,
            'omset' => 62960928,
            'tarif' => 10,
            'jml_bayar' => 6296093,
        ])->assertRedirect();

        $sptpd = \App\Models\SptpdListrik::orderByDesc('id')->firstOrFail();

        $editRes = $this->actingAs($this->admin)->get("/pendataan/sptpd/LIS/{$sptpd->id}/edit");
        $editRes->assertOk();
        $html = $editRes->getContent();
        $this->assertMatchesRegularExpression(
            '/<option[^>]*value="5\.05\.0000123\.09\.01"[^>]*selected/s',
            $html
        );
    }
}
