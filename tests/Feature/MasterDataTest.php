<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Kecamatan;
use App\Models\MasterRekening;
use Database\Seeders\SopdDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MasterDataTest extends TestCase
{
    use RefreshDatabase;

    protected Admin $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(SopdDemoSeeder::class);
        $this->admin = Admin::where('username', 'admin')->firstOrFail();
    }

    public function test_kecamatan_crud(): void
    {
        $this->actingAs($this->admin)
            ->post('/master/kecamatan', [
                'kode_kecamatan' => '99',
                'nama_kecamatan' => 'Kecamatan Uji',
            ])
            ->assertRedirect('/master/kecamatan');

        $this->assertDatabaseHas('kecamatan', ['kode_kecamatan' => '99', 'nama_kecamatan' => 'Kecamatan Uji']);

        $kec = Kecamatan::where('kode_kecamatan', '99')->firstOrFail();
        $this->actingAs($this->admin)
            ->put("/master/kecamatan/{$kec->id}", [
                'kode_kecamatan' => '99',
                'nama_kecamatan' => 'Kecamatan Uji Revisi',
            ])
            ->assertRedirect('/master/kecamatan');

        $this->assertDatabaseHas('kecamatan', ['nama_kecamatan' => 'Kecamatan Uji Revisi']);

        $this->actingAs($this->admin)
            ->delete("/master/kecamatan/{$kec->id}")
            ->assertRedirect('/master/kecamatan');

        $this->assertDatabaseMissing('kecamatan', ['id' => $kec->id]);
    }

    public function test_rekening_and_user_group_management(): void
    {
        $this->actingAs($this->admin)
            ->post('/master/rekening', [
                'kd_rek' => '4.1.1.99.01',
                'nm_rek' => 'Pajak Uji Coba',
                'jns_pajak' => '01',
                'tarif_pajak' => 15,
                'status_aktif' => 1,
            ])
            ->assertRedirect('/master/rekening');

        $this->assertTrue(MasterRekening::where('kd_rek', '4.1.1.99.01')->exists());

        $this->actingAs($this->admin)
            ->post('/master/groups', [
                'nm_modul' => 'KASI UJI',
                'menus' => ['A', 'D', 'D1'],
            ])
            ->assertRedirect('/master/groups');

        $this->assertDatabaseHas('menu_modul', ['nm_modul' => 'KASI UJI', 'menu' => 'A|D|D1']);
    }
}
