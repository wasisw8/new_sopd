<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SopdDemoSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();
        $year = (int) $now->format('Y');
        $shortYear = $now->format('y');

        // 1. Master SPTPD (9 Jenis Pajak Daerah)
        $masterSptpd = [
            ['id' => 1, 'kode_sptpd' => 'HTL', 'nama_sptpd' => 'Hotel', 'kode_tbp' => 'HTL', 'max' => '0', 'kode_pajak' => '01'],
            ['id' => 2, 'kode_sptpd' => 'RES', 'nama_sptpd' => 'Restoran', 'kode_tbp' => 'RS', 'max' => '0', 'kode_pajak' => '02'],
            ['id' => 3, 'kode_sptpd' => 'HIB', 'nama_sptpd' => 'Hiburan', 'kode_tbp' => 'HB', 'max' => '0', 'kode_pajak' => '03'],
            ['id' => 4, 'kode_sptpd' => 'REK', 'nama_sptpd' => 'Reklame', 'kode_tbp' => 'RK', 'max' => '0', 'kode_pajak' => '04'],
            ['id' => 5, 'kode_sptpd' => 'LIS', 'nama_sptpd' => 'Penerangan Jalan', 'kode_tbp' => 'PJJ', 'max' => '0', 'kode_pajak' => '05'],
            ['id' => 6, 'kode_sptpd' => 'GAL', 'nama_sptpd' => 'Mineral Bukan Logam dan Batuan', 'kode_tbp' => 'MBLB', 'max' => '0', 'kode_pajak' => '06'],
            ['id' => 7, 'kode_sptpd' => 'PKR', 'nama_sptpd' => 'Parkir', 'kode_tbp' => 'PK', 'max' => '0', 'kode_pajak' => '07'],
            ['id' => 8, 'kode_sptpd' => 'AIR', 'nama_sptpd' => 'Air Tanah', 'kode_tbp' => 'AT', 'max' => '0', 'kode_pajak' => '08'],
            ['id' => 9, 'kode_sptpd' => 'WLT', 'nama_sptpd' => 'Burung Walet', 'kode_tbp' => 'RET.WALET', 'max' => '0', 'kode_pajak' => '09'],
        ];
        foreach ($masterSptpd as $row) {
            DB::table('master_sptpd')->updateOrInsert(['kode_sptpd' => $row['kode_sptpd']], $row);
        }

        // 2. Menu by Modul & Role Groups
        $menus = [
            ['kode' => 'A', 'menu' => 'Dashboard', 'parent' => '0', 'posisi' => 1, 'display' => 1, 'controller' => 'dashboard'],
            ['kode' => 'B', 'menu' => 'Master Data', 'parent' => '0', 'posisi' => 2, 'display' => 1, 'controller' => 'master'],
            ['kode' => 'B3', 'menu' => 'User Group', 'parent' => 'B', 'posisi' => 1, 'display' => 1, 'controller' => 'master/groups'],
            ['kode' => 'B4', 'menu' => 'Master Kecamatan', 'parent' => 'B', 'posisi' => 2, 'display' => 1, 'controller' => 'master/kecamatan'],
            ['kode' => 'B5', 'menu' => 'Master Kelurahan/Desa', 'parent' => 'B', 'posisi' => 3, 'display' => 1, 'controller' => 'master/kelurahan'],
            ['kode' => 'B7', 'menu' => 'User Account', 'parent' => 'B', 'posisi' => 4, 'display' => 1, 'controller' => 'master/users'],
            ['kode' => 'B8', 'menu' => 'Master Tarif Reklame', 'parent' => 'B', 'posisi' => 5, 'display' => 1, 'controller' => 'master/tarif-reklame'],
            ['kode' => 'B9', 'menu' => 'Master SPTPD', 'parent' => 'B', 'posisi' => 6, 'display' => 1, 'controller' => 'master/sptpd'],
            ['kode' => 'B10', 'menu' => 'Master Rekening', 'parent' => 'B', 'posisi' => 7, 'display' => 1, 'controller' => 'master/rekening'],
            ['kode' => 'B18', 'menu' => 'Target Pajak', 'parent' => 'B', 'posisi' => 8, 'display' => 1, 'controller' => 'master/target-pajak'],
            ['kode' => 'B19', 'menu' => 'Master Tanda Tangan', 'parent' => 'B', 'posisi' => 9, 'display' => 1, 'controller' => 'master/tanda-tangan'],
            ['kode' => 'B22', 'menu' => 'Master Jenis Usaha', 'parent' => 'B', 'posisi' => 10, 'display' => 1, 'controller' => 'master/jenis-usaha'],
            ['kode' => 'C', 'menu' => 'Pendaftaran', 'parent' => '0', 'posisi' => 3, 'display' => 1, 'controller' => 'pendaftaran'],
            ['kode' => 'C1', 'menu' => 'Data Register WP', 'parent' => 'C', 'posisi' => 1, 'display' => 1, 'controller' => 'pendaftaran/register'],
            ['kode' => 'C2', 'menu' => 'Identitas Pemilik', 'parent' => 'C', 'posisi' => 2, 'display' => 1, 'controller' => 'pendaftaran/pemilik'],
            ['kode' => 'C3', 'menu' => 'Identitas Usaha / WP', 'parent' => 'C', 'posisi' => 3, 'display' => 1, 'controller' => 'pendaftaran/perusahaan'],
            ['kode' => 'C4', 'menu' => 'Surat Pengukuhan', 'parent' => 'C', 'posisi' => 4, 'display' => 1, 'controller' => 'pendaftaran/pengukuhan'],
            ['kode' => 'D', 'menu' => 'Pendataan Pajak (SPTPD)', 'parent' => '0', 'posisi' => 4, 'display' => 1, 'controller' => 'pendataan/sptpd'],
            ['kode' => 'D1', 'menu' => 'SPTPD Hotel', 'parent' => 'D', 'posisi' => 1, 'display' => 1, 'controller' => 'pendataan/sptpd/HTL'],
            ['kode' => 'D2', 'menu' => 'SPTPD Restoran', 'parent' => 'D', 'posisi' => 2, 'display' => 1, 'controller' => 'pendataan/sptpd/RES'],
            ['kode' => 'D3', 'menu' => 'SPTPD Reklame', 'parent' => 'D', 'posisi' => 3, 'display' => 1, 'controller' => 'pendataan/sptpd/REK'],
            ['kode' => 'D4', 'menu' => 'SPTPD Hiburan', 'parent' => 'D', 'posisi' => 4, 'display' => 1, 'controller' => 'pendataan/sptpd/HIB'],
            ['kode' => 'D5', 'menu' => 'SPTPD Penerangan Jalan', 'parent' => 'D', 'posisi' => 5, 'display' => 1, 'controller' => 'pendataan/sptpd/LIS'],
            ['kode' => 'D6', 'menu' => 'SPTPD Mineral Bukan Logam', 'parent' => 'D', 'posisi' => 6, 'display' => 1, 'controller' => 'pendataan/sptpd/GAL'],
            ['kode' => 'D7', 'menu' => 'SPTPD Burung Walet', 'parent' => 'D', 'posisi' => 7, 'display' => 1, 'controller' => 'pendataan/sptpd/WLT'],
            ['kode' => 'D8', 'menu' => 'SPTPD Parkir', 'parent' => 'D', 'posisi' => 8, 'display' => 1, 'controller' => 'pendataan/sptpd/PKR'],
            ['kode' => 'D9', 'menu' => 'SPTPD Air Tanah', 'parent' => 'D', 'posisi' => 9, 'display' => 1, 'controller' => 'pendataan/sptpd/AIR'],
            ['kode' => 'E', 'menu' => 'Penetapan Pajak', 'parent' => '0', 'posisi' => 5, 'display' => 1, 'controller' => 'penetapan'],
            ['kode' => 'E1', 'menu' => 'Nota Hitung Pajak (NHP)', 'parent' => 'E', 'posisi' => 1, 'display' => 1, 'controller' => 'penetapan/nota-hitung'],
            ['kode' => 'E2', 'menu' => 'Surat Ketetapan Pajak (SKPD)', 'parent' => 'E', 'posisi' => 2, 'display' => 1, 'controller' => 'penetapan/skpd'],
            ['kode' => 'F', 'menu' => 'Pembayaran (BKP)', 'parent' => '0', 'posisi' => 6, 'display' => 1, 'controller' => 'pembayaran'],
            ['kode' => 'F1', 'menu' => 'Surat Setoran Pajak (SSPD)', 'parent' => 'F', 'posisi' => 1, 'display' => 1, 'controller' => 'pembayaran/sspd'],
            ['kode' => 'F6', 'menu' => 'Surat Setoran Retribusi (SSRD)', 'parent' => 'F', 'posisi' => 2, 'display' => 1, 'controller' => 'retribusi/ssrd'],
            ['kode' => 'F7', 'menu' => 'Fiskal Pajak Reklame', 'parent' => 'F', 'posisi' => 3, 'display' => 1, 'controller' => 'penagihan/fiskal-reklame'],
            ['kode' => 'H', 'menu' => 'Penagihan & Ketetapan Lanjutan', 'parent' => '0', 'posisi' => 7, 'display' => 1, 'controller' => 'penagihan'],
            ['kode' => 'H1', 'menu' => 'Surat Pemberitahuan / Teguran', 'parent' => 'H', 'posisi' => 1, 'display' => 1, 'controller' => 'penagihan/teguran'],
            ['kode' => 'H2', 'menu' => 'STPD (Surat Tagihan Pajak)', 'parent' => 'H', 'posisi' => 2, 'display' => 1, 'controller' => 'penagihan/stpd'],
            ['kode' => 'H3', 'menu' => 'Ketetapan Lanjutan (KB/KBT/LB/N)', 'parent' => 'H', 'posisi' => 3, 'display' => 1, 'controller' => 'penagihan/ketetapan'],
            ['kode' => 'H5', 'menu' => 'Surat Paksa', 'parent' => 'H', 'posisi' => 4, 'display' => 1, 'controller' => 'penagihan/surat-paksa'],
            ['kode' => 'I', 'menu' => 'Laporan & Ekspor', 'parent' => '0', 'posisi' => 8, 'display' => 1, 'controller' => 'laporan'],
            ['kode' => 'Y', 'menu' => 'Realisasi & STS / Retribusi', 'parent' => '0', 'posisi' => 9, 'display' => 1, 'controller' => 'realisasi'],
            ['kode' => 'Y1', 'menu' => 'Rencana Kegiatan Anggaran (RKA)', 'parent' => 'Y', 'posisi' => 1, 'display' => 1, 'controller' => 'realisasi/anggaran'],
            ['kode' => 'Y2', 'menu' => 'Input STS / Cetak Bend-17', 'parent' => 'Y', 'posisi' => 2, 'display' => 1, 'controller' => 'realisasi/sts'],
            ['kode' => 'Y3', 'menu' => 'Pendataan & Penetapan Retribusi', 'parent' => 'Y', 'posisi' => 3, 'display' => 1, 'controller' => 'retribusi/sptrd'],
        ];
        foreach ($menus as $m) {
            DB::table('menu_by_modul')->updateOrInsert(['kode' => $m['kode']], array_merge($m, ['app' => 1]));
        }

        $allCodes = implode('|', array_column($menus, 'kode'));
        $moduls = [
            ['id_modul' => 1, 'nm_modul' => 'ADMIN', 'menu' => $allCodes, 'author' => 'SYSTEM'],
            ['id_modul' => 2, 'nm_modul' => 'OPERATOR PENDATAAN', 'menu' => 'A|C|C1|C2|C3|C4|D|D1|D2|D3|D4|D5|D6|D7|D8|D9', 'author' => 'SYSTEM'],
            ['id_modul' => 3, 'nm_modul' => 'OPERATOR PENETAPAN', 'menu' => 'A|E|E1|E2|D|D1|D2|D3|D4|D5|D6|D7|D8|D9', 'author' => 'SYSTEM'],
            ['id_modul' => 4, 'nm_modul' => 'BENDAHARA PENERIMAAN', 'menu' => 'A|F|F1|F6|F7|E|E2|I|Y|Y1|Y2', 'author' => 'SYSTEM'],
        ];
        foreach ($moduls as $mod) {
            DB::table('menu_modul')->updateOrInsert(['id_modul' => $mod['id_modul']], array_merge($mod, ['created' => $now]));
        }

        // 3. Admin Users
        $admins = [
            [
                'username' => 'admin',
                'nama' => 'Administrator Bapenda',
                'telp' => '0564-21001',
                'email' => 'admin@bapenda.sanggau.go.id',
                'password' => Hash::make('admin123'),
                'id_modul' => '1',
                'nip' => '19850101 201001 1 001',
                'bagian' => 'Pengolahan Data & Sistem',
                'kd_skpd' => '4.04.01',
                'app' => 1,
                'author' => 'SYSTEM',
                'created' => $now,
            ],
            [
                'username' => 'operator',
                'nama' => 'Petugas Pendataan',
                'telp' => '0564-21002',
                'email' => 'pendataan@bapenda.sanggau.go.id',
                'password' => Hash::make('operator123'),
                'id_modul' => '2',
                'nip' => '19900412 201503 1 004',
                'bagian' => 'Bidang Pendataan & Pelayanan',
                'kd_skpd' => '4.04.01',
                'app' => 1,
                'author' => 'admin',
                'created' => $now,
            ],
            [
                'username' => 'bendahara',
                'nama' => 'Bendahara Penerimaan',
                'telp' => '0564-21003',
                'email' => 'bendahara@bapenda.sanggau.go.id',
                'password' => Hash::make('bendahara123'),
                'id_modul' => '4',
                'nip' => '19880719 201402 2 002',
                'bagian' => 'Bidang Pembukuan & Penerimaan',
                'kd_skpd' => '4.04.01',
                'app' => 1,
                'author' => 'admin',
                'created' => $now,
            ],
        ];
        foreach ($admins as $adm) {
            DB::table('admin')->updateOrInsert(['username' => $adm['username']], $adm);
        }

        // 4. Kecamatan & Kelurahan Kabupaten Sanggau
        $kecamatan = [
            ['kode_kecamatan' => '00', 'nama_kecamatan' => 'Luar Daerah'],
            ['kode_kecamatan' => '01', 'nama_kecamatan' => 'Kapuas'],
            ['kode_kecamatan' => '02', 'nama_kecamatan' => 'Parindu'],
            ['kode_kecamatan' => '03', 'nama_kecamatan' => 'Kembayan'],
            ['kode_kecamatan' => '04', 'nama_kecamatan' => 'Beduai'],
            ['kode_kecamatan' => '05', 'nama_kecamatan' => 'Jangkang'],
            ['kode_kecamatan' => '09', 'nama_kecamatan' => 'Tayan Hulu'],
            ['kode_kecamatan' => '10', 'nama_kecamatan' => 'Balai'],
            ['kode_kecamatan' => '11', 'nama_kecamatan' => 'Meliau'],
            ['kode_kecamatan' => '12', 'nama_kecamatan' => 'Toba'],
            ['kode_kecamatan' => '13', 'nama_kecamatan' => 'Bonti'],
            ['kode_kecamatan' => '15', 'nama_kecamatan' => 'Tayan Hilir'],
            ['kode_kecamatan' => '16', 'nama_kecamatan' => 'Sekayam'],
            ['kode_kecamatan' => '19', 'nama_kecamatan' => 'Noyan'],
            ['kode_kecamatan' => '20', 'nama_kecamatan' => 'Mukok'],
            ['kode_kecamatan' => '21', 'nama_kecamatan' => 'Entikong'],
        ];
        foreach ($kecamatan as $k) {
            DB::table('kecamatan')->updateOrInsert(['kode_kecamatan' => $k['kode_kecamatan']], $k);
        }

        $kelurahan = [
            ['kode_kelurahan' => '0101', 'nama_kelurahan' => 'Beringin', 'kode_kecamatan' => '01'],
            ['kode_kelurahan' => '0102', 'nama_kelurahan' => 'Ilir Kota', 'kode_kecamatan' => '01'],
            ['kode_kelurahan' => '0103', 'nama_kelurahan' => 'Tanjung Sekayam', 'kode_kecamatan' => '01'],
            ['kode_kelurahan' => '0104', 'nama_kelurahan' => 'Tanjung Kapuas', 'kode_kecamatan' => '01'],
            ['kode_kelurahan' => '0105', 'nama_kelurahan' => 'Bunut', 'kode_kecamatan' => '01'],
            ['kode_kelurahan' => '0106', 'nama_kelurahan' => 'Sungai Sengkuang', 'kode_kecamatan' => '01'],
            ['kode_kelurahan' => '0201', 'nama_kelurahan' => 'Pusat Damai', 'kode_kecamatan' => '02'],
            ['kode_kelurahan' => '0202', 'nama_kelurahan' => 'Sebara', 'kode_kecamatan' => '02'],
            ['kode_kelurahan' => '0901', 'nama_kelurahan' => 'Sosok', 'kode_kecamatan' => '09'],
            ['kode_kelurahan' => '1001', 'nama_kelurahan' => 'Batang Tarang', 'kode_kecamatan' => '10'],
            ['kode_kelurahan' => '1501', 'nama_kelurahan' => 'Pedalaman', 'kode_kecamatan' => '15'],
            ['kode_kelurahan' => '1502', 'nama_kelurahan' => 'Kawat', 'kode_kecamatan' => '15'],
            ['kode_kelurahan' => '1601', 'nama_kelurahan' => 'Balai Karangan', 'kode_kecamatan' => '16'],
            ['kode_kelurahan' => '2001', 'nama_kelurahan' => 'Kedukul', 'kode_kecamatan' => '20'],
            ['kode_kelurahan' => '2101', 'nama_kelurahan' => 'Entikong', 'kode_kecamatan' => '21'],
        ];
        foreach ($kelurahan as $kel) {
            DB::table('kelurahan')->updateOrInsert(['kode_kelurahan' => $kel['kode_kelurahan']], $kel);
        }

        // 5. Master Rekening
        $rekening = [
            ['kd_rek' => '4.1.1.01.04', 'nm_rek' => 'Hotel Bintang Tiga', 'jns_pajak' => '01', 'tarif_pajak' => 10, 'status_aktif' => 1, 'pajak' => '1'],
            ['kd_rek' => '4.1.1.01.07', 'nm_rek' => 'Hotel Melati Tiga', 'jns_pajak' => '01', 'tarif_pajak' => 10, 'status_aktif' => 1, 'pajak' => '1'],
            ['kd_rek' => '4.1.1.01.12', 'nm_rek' => 'Losmen / Rumah Penginapan / Wisma', 'jns_pajak' => '01', 'tarif_pajak' => 10, 'status_aktif' => 1, 'pajak' => '1'],
            ['kd_rek' => '4.1.1.02.01', 'nm_rek' => 'Restoran dan Sejenisnya', 'jns_pajak' => '02', 'tarif_pajak' => 10, 'status_aktif' => 1, 'pajak' => '2'],
            ['kd_rek' => '4.1.1.02.02', 'nm_rek' => 'Rumah Makan / Kafe', 'jns_pajak' => '02', 'tarif_pajak' => 10, 'status_aktif' => 1, 'pajak' => '2'],
            ['kd_rek' => '4.1.1.02.07', 'nm_rek' => 'Jasa Boga / Katering', 'jns_pajak' => '02', 'tarif_pajak' => 10, 'status_aktif' => 1, 'pajak' => '2'],
            ['kd_rek' => '4.1.1.03.01', 'nm_rek' => 'Tontonan Film / Bioskop', 'jns_pajak' => '03', 'tarif_pajak' => 15, 'status_aktif' => 1, 'pajak' => '3'],
            ['kd_rek' => '4.1.1.03.04', 'nm_rek' => 'Permainan Bilyar / Karaoke / Kebugaran', 'jns_pajak' => '03', 'tarif_pajak' => 25, 'status_aktif' => 1, 'pajak' => '3'],
            ['kd_rek' => '4.1.1.04.01', 'nm_rek' => 'Reklame Papan / Billboard / Videotron', 'jns_pajak' => '04', 'tarif_pajak' => 25, 'status_aktif' => 1, 'pajak' => '4'],
            ['kd_rek' => '4.1.1.04.02', 'nm_rek' => 'Reklame Kain / Spanduk / Umbul-umbul', 'jns_pajak' => '04', 'tarif_pajak' => 25, 'status_aktif' => 1, 'pajak' => '4'],
            ['kd_rek' => '4.1.1.05.01', 'nm_rek' => 'Penerangan Jalan PLN', 'jns_pajak' => '05', 'tarif_pajak' => 10, 'status_aktif' => 1, 'pajak' => '5'],
            ['kd_rek' => '4.1.1.05.02', 'nm_rek' => 'Penerangan Jalan Non-PLN / Genset Industri', 'jns_pajak' => '05', 'tarif_pajak' => 3, 'status_aktif' => 1, 'pajak' => '5'],
            ['kd_rek' => '4.1.1.06.01', 'nm_rek' => 'Pasir / Batu / Kerikil (MBLB)', 'jns_pajak' => '06', 'tarif_pajak' => 20, 'status_aktif' => 1, 'pajak' => '6', 'tarif_minerba' => 25],
            ['kd_rek' => '4.1.1.06.02', 'nm_rek' => 'Tanah Urug / Sirtu / Granit', 'jns_pajak' => '06', 'tarif_pajak' => 20, 'status_aktif' => 1, 'pajak' => '6', 'tarif_minerba' => 25],
            ['kd_rek' => '4.1.1.07.01', 'nm_rek' => 'Penyelenggaraan Tempat Parkir Khusus', 'jns_pajak' => '07', 'tarif_pajak' => 20, 'status_aktif' => 1, 'pajak' => '7'],
            ['kd_rek' => '4.1.1.08.01', 'nm_rek' => 'Pengambilan dan Pemanfaatan Air Tanah', 'jns_pajak' => '08', 'tarif_pajak' => 20, 'status_aktif' => 1, 'pajak' => '8'],
            ['kd_rek' => '4.1.1.09.01', 'nm_rek' => 'Pengusahaan Sarang Burung Walet', 'jns_pajak' => '09', 'tarif_pajak' => 10, 'status_aktif' => 1, 'pajak' => '9'],
        ];
        foreach ($rekening as $rek) {
            DB::table('master_rekening')->updateOrInsert(['kd_rek' => $rek['kd_rek']], array_merge($rek, ['created' => $now, 'author' => 'admin']));
        }

        // 6. Jenis Usaha, Status, Tarif Reklame, Tanda Tangan
        $jenisUsaha = [
            ['kd_jns' => '01', 'nm_usaha' => 'Perhotelan / Penginapan'],
            ['kd_jns' => '02', 'nm_usaha' => 'Restoran / Rumah Makan / Kafe'],
            ['kd_jns' => '03', 'nm_usaha' => 'Hiburan / Rekreasi'],
            ['kd_jns' => '04', 'nm_usaha' => 'Periklanan / Reklame'],
            ['kd_jns' => '05', 'nm_usaha' => 'Tenaga Listrik / Perkebunan'],
            ['kd_jns' => '06', 'nm_usaha' => 'Pertambangan MBLB / Kuari'],
            ['kd_jns' => '07', 'nm_usaha' => 'Jasa Parkir'],
            ['kd_jns' => '08', 'nm_usaha' => 'Air Tanah Industri'],
            ['kd_jns' => '09', 'nm_usaha' => 'Budidaya Sarang Burung Walet'],
        ];
        foreach ($jenisUsaha as $ju) {
            DB::table('jenis_usaha')->updateOrInsert(['kd_jns' => $ju['kd_jns']], $ju);
        }

        foreach ([['nm_status' => 'Milik Sendiri'], ['nm_status' => 'Sewa / Kontrak'], ['nm_status' => 'Kerjasama / HGB']] as $st) {
            DB::table('status')->updateOrInsert(['nm_status' => $st['nm_status']], $st);
        }

        $tarifReklame = [
            ['kd_rek_reklame' => '4.1.1.04.01', 'lokasi' => 'Kelas Jalan Utama', 'waktu' => 'Tahunan', 'tarif' => 150000, 'nsl' => 1.5],
            ['kd_rek_reklame' => '4.1.1.04.01', 'lokasi' => 'Kelas Jalan Sekunder', 'waktu' => 'Tahunan', 'tarif' => 100000, 'nsl' => 1.2],
            ['kd_rek_reklame' => '4.1.1.04.02', 'lokasi' => 'Kawasan Strategis', 'waktu' => 'Bulanan', 'tarif' => 45000, 'nsl' => 1.0],
        ];
        foreach ($tarifReklame as $tr) {
            DB::table('tarif_reklame')->updateOrInsert([
                'kd_rek_reklame' => $tr['kd_rek_reklame'],
                'lokasi' => $tr['lokasi'],
            ], $tr);
        }

        $ttd = [
            ['nama_ttd' => 'Wellem Suherman, S.H.', 'nip_ttd' => '19740923 200312 1 002', 'jabatan_ttd' => 'Kepala Badan Pendapatan Daerah Kab. Sanggau', 'status_jabatan' => 1],
            ['nama_ttd' => 'Ariyanto, S.E.', 'nip_ttd' => '19791209 200902 1 007', 'jabatan_ttd' => 'Kabid Penetapan dan Pengolahan Data', 'status_jabatan' => 3],
            ['nama_ttd' => 'Cosmas, S.E.', 'nip_ttd' => '19751019 200902 1 002', 'jabatan_ttd' => 'Kabid Pendataan dan Pelayanan', 'status_jabatan' => 3],
        ];
        foreach ($ttd as $t) {
            DB::table('master_tanda_tangan')->updateOrInsert(['nip_ttd' => $t['nip_ttd']], $t);
        }

        // 7. Target Pajak Tahun Berjalan
        $targets = [
            ['jenis_pajak' => 'HTL', 'nama_pajak' => 'Pajak Hotel', 'target' => 850000000, 'apbd' => 850000000, 'jml_wp' => 28],
            ['jenis_pajak' => 'RES', 'nama_pajak' => 'Pajak Restoran', 'target' => 2400000000, 'apbd' => 2400000000, 'jml_wp' => 145],
            ['jenis_pajak' => 'HIB', 'nama_pajak' => 'Pajak Hiburan', 'target' => 240000000, 'apbd' => 240000000, 'jml_wp' => 14],
            ['jenis_pajak' => 'REK', 'nama_pajak' => 'Pajak Reklame', 'target' => 920000000, 'apbd' => 920000000, 'jml_wp' => 82],
            ['jenis_pajak' => 'LIS', 'nama_pajak' => 'Pajak Penerangan Jalan', 'target' => 12500000000, 'apbd' => 12500000000, 'jml_wp' => 24],
            ['jenis_pajak' => 'GAL', 'nama_pajak' => 'Pajak Mineral Bukan Logam & Batuan', 'target' => 3100000000, 'apbd' => 3100000000, 'jml_wp' => 31],
            ['jenis_pajak' => 'PKR', 'nama_pajak' => 'Pajak Parkir', 'target' => 180000000, 'apbd' => 180000000, 'jml_wp' => 12],
            ['jenis_pajak' => 'AIR', 'nama_pajak' => 'Pajak Air Tanah', 'target' => 750000000, 'apbd' => 750000000, 'jml_wp' => 19],
            ['jenis_pajak' => 'WLT', 'nama_pajak' => 'Pajak Sarang Burung Walet', 'target' => 320000000, 'apbd' => 320000000, 'jml_wp' => 42],
        ];
        foreach ($targets as $tg) {
            DB::table('target_pajak')->updateOrInsert(
                ['jenis_pajak' => $tg['jenis_pajak'], 'tahun' => $year],
                array_merge($tg, ['tahun' => $year, 'tgl_input' => $now->toDateString()])
            );
        }

        // Only seed transactional demo data when identitas_perusahaan is empty
        if (DB::table('identitas_perusahaan')->count() > 0) {
            return;
        }

        // 8. Sample Register, Pemilik, Perusahaan, Pengukuhan
        DB::table('register')->insert([
            [
                'no_daftar' => "REG-{$year}-0001",
                'nama_perusahaan' => 'Hotel Melati Kapuas Indah',
                'alamat_perusahaan' => 'Jl. Jenderal Sudirman No. 42, Beringin',
                'kelurahan' => '0101',
                'kecamatan' => '01',
                'kabupaten' => 'Sanggau',
                'telp' => '081256001122',
                'npwpd_pemilik' => 'P.1.0000001.01.0101',
                'nama_pemilik' => 'Hendra Wijaya',
                'alamat_pemilik' => 'Jl. Ahmad Yani No. 18, Sanggau',
                'kelurahan_pemilik' => '0101',
                'kecamatan_pemilik' => '01',
                'kabupaten_pemilik' => 'Sanggau',
                'telp_pemilik' => '081256001122',
                'jenis_usaha' => 1,
                'status_usaha' => 1,
                'jenis_pajak' => 1,
                'perkiraan_omset' => 85000000,
                'tgl_daftar' => $now->copy()->subMonths(6)->toDateString(),
                'status_laporan' => 'APPROVED',
                'author' => 'admin',
                'created' => $now->copy()->subMonths(6),
            ],
            [
                'no_daftar' => "REG-{$year}-0002",
                'nama_perusahaan' => 'Restoran Borneo Rasa',
                'alamat_perusahaan' => 'Jl. Dr. Setia Budi No. 15, Ilir Kota',
                'kelurahan' => '0102',
                'kecamatan' => '01',
                'kabupaten' => 'Sanggau',
                'telp' => '081345009988',
                'npwpd_pemilik' => 'P.1.0000002.01.0102',
                'nama_pemilik' => 'Siti Rahmawati',
                'alamat_pemilik' => 'Jl. Kartini No. 7, Ilir Kota',
                'kelurahan_pemilik' => '0102',
                'kecamatan_pemilik' => '01',
                'kabupaten_pemilik' => 'Sanggau',
                'telp_pemilik' => '081345009988',
                'jenis_usaha' => 2,
                'status_usaha' => 1,
                'jenis_pajak' => 2,
                'perkiraan_omset' => 62000000,
                'tgl_daftar' => $now->copy()->subDays(2),
                'status_laporan' => 'PENDING',
                'author' => 'operator',
                'created' => $now->copy()->subDays(2),
            ],
        ]);

        $owners = [
            ['npwpd_pemilik' => 'P.1.0000001.01.0101', 'jns_identitas' => 'KTP', 'kewarganegaraan' => 'WNI', 'no_identitas' => '6103011205800001', 'nama_pemilik' => 'Hendra Wijaya', 'alamat_pemilik' => 'Jl. Ahmad Yani No. 18, Sanggau', 'desa_kel2' => '0101', 'kecamatan' => '01', 'kabupaten' => 'Sanggau', 'hp' => '081256001122', 'created' => $now, 'author' => 'admin', 'status' => 1],
            ['npwpd_pemilik' => 'P.1.0000002.01.0102', 'jns_identitas' => 'KTP', 'kewarganegaraan' => 'WNI', 'no_identitas' => '6103015408860003', 'nama_pemilik' => 'Siti Rahmawati', 'alamat_pemilik' => 'Jl. Kartini No. 7, Ilir Kota', 'desa_kel2' => '0102', 'kecamatan' => '01', 'kabupaten' => 'Sanggau', 'hp' => '081345009988', 'created' => $now, 'author' => 'admin', 'status' => 1],
            ['npwpd_pemilik' => 'P.1.0000003.15.1501', 'jns_identitas' => 'KTP', 'kewarganegaraan' => 'WNI', 'no_identitas' => '6103152203780002', 'nama_pemilik' => 'Andreas Sihombing', 'alamat_pemilik' => 'Jl. Trans Kalimantan Km. 12, Tayan Hilir', 'desa_kel2' => '1501', 'kecamatan' => '15', 'kabupaten' => 'Sanggau', 'hp' => '081157223344', 'created' => $now, 'author' => 'admin', 'status' => 1],
            ['npwpd_pemilik' => 'P.1.0000004.09.0901', 'jns_identitas' => 'KTP', 'kewarganegaraan' => 'WNI', 'no_identitas' => '6103091009820005', 'nama_pemilik' => 'Budi Santoso', 'alamat_pemilik' => 'Jl. Sosok Raya No. 88, Tayan Hulu', 'desa_kel2' => '0901', 'kecamatan' => '09', 'kabupaten' => 'Sanggau', 'hp' => '082155667788', 'created' => $now, 'author' => 'admin', 'status' => 1],
            ['npwpd_pemilik' => 'P.1.0000005.21.2101', 'jns_identitas' => 'KTP', 'kewarganegaraan' => 'WNI', 'no_identitas' => '6103210402750001', 'nama_pemilik' => 'Yohanes Liem', 'alamat_pemilik' => 'Jl. Lintas Malindo No. 3, Entikong', 'desa_kel2' => '2101', 'kecamatan' => '21', 'kabupaten' => 'Sanggau', 'hp' => '081288990011', 'created' => $now, 'author' => 'admin', 'status' => 1],
        ];
        DB::table('identitas_pemilik')->insert($owners);

        $companies = [
            ['npwpd_perusahaan' => '1.01.0000001.01.0101', 'nama_perusahaan' => 'Hotel Melati Kapuas Indah', 'alamat_perusahaan' => 'Jl. Jend. Sudirman No. 42, Kapuas', 'kelurahan' => '0101', 'kecamatan' => '01', 'kabupaten' => 'Sanggau', 'telp' => '0564-21201', 'npwpd_pemilik' => 'P.1.0000001.01.0101', 'nama_pemilik' => 'Hendra Wijaya', 'jenis_usaha' => 1, 'jenis_pajak' => 1, 'tgl_daftar' => $now->copy()->subMonths(11), 'terdaftar' => $now->copy()->subMonths(11)->toDateString(), 'kode_kelurahan' => '0101', 'kode_kecamatan' => '01', 'status_aktip' => 'AKTIF', 'author' => 'admin', 'created' => $now],
            ['npwpd_perusahaan' => '2.02.0000002.01.0102', 'nama_perusahaan' => 'RM Pondok Kapuas', 'alamat_perusahaan' => 'Jl. R.E. Martadinata No. 9, Ilir Kota', 'kelurahan' => '0102', 'kecamatan' => '01', 'kabupaten' => 'Sanggau', 'telp' => '0564-21450', 'npwpd_pemilik' => 'P.1.0000002.01.0102', 'nama_pemilik' => 'Siti Rahmawati', 'jenis_usaha' => 2, 'jenis_pajak' => 2, 'tgl_daftar' => $now->copy()->subMonths(10), 'terdaftar' => $now->copy()->subMonths(10)->toDateString(), 'kode_kelurahan' => '0102', 'kode_kecamatan' => '01', 'status_aktip' => 'AKTIF', 'author' => 'admin', 'created' => $now],
            ['npwpd_perusahaan' => '4.04.0000003.01.0101', 'nama_perusahaan' => 'CV Sanggau Media Promo', 'alamat_perusahaan' => 'Jl. Ahmad Yani Simpang Tiga, Beringin', 'kelurahan' => '0101', 'kecamatan' => '01', 'kabupaten' => 'Sanggau', 'telp' => '081256778899', 'npwpd_pemilik' => 'P.1.0000001.01.0101', 'nama_pemilik' => 'Hendra Wijaya', 'jenis_usaha' => 4, 'jenis_pajak' => 4, 'tgl_daftar' => $now->copy()->subMonths(9), 'terdaftar' => $now->copy()->subMonths(9)->toDateString(), 'kode_kelurahan' => '0101', 'kode_kecamatan' => '01', 'status_aktip' => 'AKTIF', 'author' => 'admin', 'created' => $now],
            ['npwpd_perusahaan' => '5.05.0000004.15.1501', 'nama_perusahaan' => 'PT PLN (Persero) UP3 Sanggau', 'alamat_perusahaan' => 'Jl. Jend. Ahmad Yani No. 1, Tayan Hilir', 'kelurahan' => '1501', 'kecamatan' => '15', 'kabupaten' => 'Sanggau', 'telp' => '0564-21123', 'npwpd_pemilik' => 'P.1.0000003.15.1501', 'nama_pemilik' => 'Andreas Sihombing', 'jenis_usaha' => 5, 'jenis_pajak' => 5, 'tgl_daftar' => $now->copy()->subMonths(12), 'terdaftar' => $now->copy()->subMonths(12)->toDateString(), 'kode_kelurahan' => '1501', 'kode_kecamatan' => '15', 'status_aktip' => 'AKTIF', 'author' => 'admin', 'created' => $now],
            ['npwpd_perusahaan' => '6.06.0000005.09.0901', 'nama_perusahaan' => 'PT Khatulistiwa Quarry MBLB', 'alamat_perusahaan' => 'Jl. Raya Sosok Km. 5, Tayan Hulu', 'kelurahan' => '0901', 'kecamatan' => '09', 'kabupaten' => 'Sanggau', 'telp' => '082155667788', 'npwpd_pemilik' => 'P.1.0000004.09.0901', 'nama_pemilik' => 'Budi Santoso', 'jenis_usaha' => 6, 'jenis_pajak' => 6, 'tgl_daftar' => $now->copy()->subMonths(8), 'terdaftar' => $now->copy()->subMonths(8)->toDateString(), 'kode_kelurahan' => '0901', 'kode_kecamatan' => '09', 'status_aktip' => 'AKTIF', 'author' => 'admin', 'created' => $now],
            ['npwpd_perusahaan' => '8.08.0000006.21.2101', 'nama_perusahaan' => 'PT Agro Sawit Entikong', 'alamat_perusahaan' => 'Jl. Lintas Malindo Km. 8, Entikong', 'kelurahan' => '2101', 'kecamatan' => '21', 'kabupaten' => 'Sanggau', 'telp' => '081288990011', 'npwpd_pemilik' => 'P.1.0000005.21.2101', 'nama_pemilik' => 'Yohanes Liem', 'jenis_usaha' => 8, 'jenis_pajak' => 8, 'tgl_daftar' => $now->copy()->subMonths(7), 'terdaftar' => $now->copy()->subMonths(7)->toDateString(), 'kode_kelurahan' => '2101', 'kode_kecamatan' => '21', 'status_aktip' => 'AKTIF', 'author' => 'admin', 'created' => $now],
        ];
        DB::table('identitas_perusahaan')->insert($companies);

        DB::table('pengukuhan')->insert([
            'npwpd' => '1.01.0000001.01.0101',
            'nama' => 'Hotel Melati Kapuas Indah',
            'alamat' => 'Jl. Jend. Sudirman No. 42, Kapuas',
            'jenis_usaha' => 1,
            'kewajiban' => 'Wajib Pungut & Lapor SPTPD Pajak Hotel setiap bulan',
            'no_ukuh' => '000000001',
            'author' => 'admin',
            'created' => $now->copy()->subMonths(6),
        ]);

        // 9. Historical SPTPD -> NHP -> SKPD -> SSPD transactions across recent months for rich analytics
        $sampleFlows = [
            ['kode' => 'LIS', 'table' => 'sptpd_listrik', 'npwpd' => '5.05.0000004.15.1501', 'nama' => 'PT PLN (Persero) UP3 Sanggau', 'alamat' => 'Jl. Jend. Ahmad Yani No. 1, Tayan Hilir', 'rek' => '4.1.1.05.01', 'nm_rek' => 'Penerangan Jalan PLN', 'omset' => 8450000000, 'tarif' => 10, 'pajak' => 845000000, 'monthsAgo' => 5, 'paid' => true, 'channel' => '2'],
            ['kode' => 'LIS', 'table' => 'sptpd_listrik', 'npwpd' => '5.05.0000004.15.1501', 'nama' => 'PT PLN (Persero) UP3 Sanggau', 'alamat' => 'Jl. Jend. Ahmad Yani No. 1, Tayan Hilir', 'rek' => '4.1.1.05.01', 'nm_rek' => 'Penerangan Jalan PLN', 'omset' => 9120000000, 'tarif' => 10, 'pajak' => 912000000, 'monthsAgo' => 4, 'paid' => true, 'channel' => '2'],
            ['kode' => 'GAL', 'table' => 'sptpd_galianc', 'npwpd' => '6.06.0000005.09.0901', 'nama' => 'PT Khatulistiwa Quarry MBLB', 'alamat' => 'Jl. Raya Sosok Km. 5, Tayan Hulu', 'rek' => '4.1.1.06.01', 'nm_rek' => 'Pasir / Batu / Kerikil (MBLB)', 'omset' => 1250000000, 'tarif' => 20, 'pajak' => 250000000, 'monthsAgo' => 3, 'paid' => true, 'channel' => '2'],
            ['kode' => 'RES', 'table' => 'sptpd_restoran', 'npwpd' => '2.02.0000002.01.0102', 'nama' => 'RM Pondok Kapuas', 'alamat' => 'Jl. R.E. Martadinata No. 9, Ilir Kota', 'rek' => '4.1.1.02.01', 'nm_rek' => 'Restoran dan Sejenisnya', 'omset' => 240000000, 'tarif' => 10, 'pajak' => 24000000, 'monthsAgo' => 2, 'paid' => true, 'channel' => '1'],
            ['kode' => 'HTL', 'table' => 'sptpd_hotel', 'npwpd' => '1.01.0000001.01.0101', 'nama' => 'Hotel Melati Kapuas Indah', 'alamat' => 'Jl. Jend. Sudirman No. 42, Kapuas', 'rek' => '4.1.1.01.07', 'nm_rek' => 'Hotel Melati Tiga', 'omset' => 185000000, 'tarif' => 10, 'pajak' => 18500000, 'monthsAgo' => 1, 'paid' => true, 'channel' => '1'],
            ['kode' => 'REK', 'table' => 'sptpd_reklame', 'npwpd' => '4.04.0000003.01.0101', 'nama' => 'CV Sanggau Media Promo', 'alamat' => 'Jl. Ahmad Yani Simpang Tiga, Beringin', 'rek' => '4.1.1.04.01', 'nm_rek' => 'Reklame Papan / Billboard / Videotron', 'omset' => 140000000, 'tarif' => 25, 'pajak' => 35000000, 'monthsAgo' => 1, 'paid' => true, 'channel' => '2'],
            ['kode' => 'AIR', 'table' => 'sptpd_air_bawah_tanah', 'npwpd' => '8.08.0000006.21.2101', 'nama' => 'PT Agro Sawit Entikong', 'alamat' => 'Jl. Lintas Malindo Km. 8, Entikong', 'rek' => '4.1.1.08.01', 'nm_rek' => 'Pengambilan dan Pemanfaatan Air Tanah', 'omset' => 210000000, 'tarif' => 20, 'pajak' => 42000000, 'monthsAgo' => 0, 'paid' => false, 'channel' => '1'],
            ['kode' => 'GAL', 'table' => 'sptpd_galianc', 'npwpd' => '6.06.0000005.09.0901', 'nama' => 'PT Khatulistiwa Quarry MBLB', 'alamat' => 'Jl. Raya Sosok Km. 5, Tayan Hulu', 'rek' => '4.1.1.06.02', 'nm_rek' => 'Tanah Urug / Sirtu / Granit', 'omset' => 480000000, 'tarif' => 20, 'pajak' => 96000000, 'monthsAgo' => 0, 'paid' => false, 'channel' => '2'],
        ];

        foreach ($sampleFlows as $idx => $flow) {
            $seq = str_pad((string) ($idx + 1), 6, '0', STR_PAD_LEFT);
            $dt = $now->copy()->subMonths($flow['monthsAgo']);
            $m1 = $dt->copy()->startOfMonth();
            $m2 = $dt->copy()->endOfMonth();
            $noSptpd = "{$seq}/{$flow['kode']}/{$shortYear}";
            $noNota = "{$seq}/NHP/{$flow['kode']}/{$shortYear}";
            $noSkpd = "{$seq}.{$flow['kode']}.{$shortYear}";
            $idBilling = '6103' . str_pad((string) ($idx + 1), 10, '0', STR_PAD_LEFT) . $shortYear . '07';
            $statusFlag = $flow['paid'] ? 1 : 0;

            DB::table('sptpd')->insert([
                'no_sptpd' => $noSptpd,
                'masa_pajak1' => $m1->format('m'),
                'masa_pajak2' => $m2->format('m'),
                'tahun' => (int) $m1->format('Y'),
                'tahun2' => (int) $m2->format('Y'),
                'jumlah' => (string) $flow['pajak'],
                'npwpd' => $flow['npwpd'],
                'author' => 'admin',
                'created' => $dt,
                'status' => 1,
                'tanggal' => $dt->toDateString(),
                'masa_pajak_1' => $m1->toDateString(),
                'masa_pajak_2' => $m2->toDateString(),
                'id_billing' => $idBilling,
            ]);

            DB::table('sptpd_child')->insert([
                'no_sptpd' => $noSptpd,
                'kd_rek' => $flow['rek'],
                'nm_rek' => $flow['nm_rek'],
                'dp' => $flow['omset'],
                'tarif' => $flow['tarif'],
                'jumlah' => $flow['pajak'],
            ]);

            // Insert into tax-specific table
            if ($flow['kode'] === 'HTL') {
                DB::table('sptpd_hotel')->insert([
                    'npwpd' => $flow['npwpd'], 'no_sptpd' => $noSptpd, 'nama_perusahaan' => $flow['nama'],
                    'alamat' => $flow['alamat'], 'cara_hitung' => 1, 'tgl_diterima' => $dt->toDateString(),
                    'thn' => (int) $m1->format('Y'), 'gol_hotel' => $flow['rek'],
                    'masa_pajak1' => $m1->toDateString(), 'masa_pajak2' => $m2->toDateString(),
                    'omset' => $flow['omset'], 'jml_bayar' => $flow['pajak'], 'author' => 'admin',
                    'created' => $dt, 'status' => $statusFlag, 'jml_kamar' => '24', 'tarif_kamar' => 350000,
                ]);
            } elseif ($flow['kode'] === 'RES') {
                DB::table('sptpd_restoran')->insert([
                    'npwpd' => $flow['npwpd'], 'no_sptpd' => $noSptpd, 'nama' => $flow['nama'],
                    'alamat' => $flow['alamat'], 'cara_hitung' => 1, 'tgl_diterima' => $dt->toDateString(),
                    'gol_restoran' => $flow['rek'], 'masa_pajak1' => $m1->toDateString(),
                    'masa_pajak2' => $m2->toDateString(), 'thn_pajak' => $m1->format('Y'),
                    'omset' => $flow['omset'], 'jml_bayar' => $flow['pajak'], 'author' => 'admin',
                    'created' => $dt, 'status' => $statusFlag, 'meja' => 18, 'kursi' => 72,
                ]);
            } elseif ($flow['kode'] === 'REK') {
                DB::table('sptpd_reklame')->insert([
                    'npwpd' => $flow['npwpd'], 'no_sptpd' => $noSptpd, 'perusahaan' => $flow['nama'],
                    'alamat' => $flow['alamat'], 'cara_hitung' => 2, 'tgl_diterima' => $dt->toDateString(),
                    'judul' => 'Billboard Sanggau Kota', 'luas' => 24, 'sisi' => 2, 'unit' => 2,
                    'masa_pajak1' => $m1->toDateString(), 'masa_pajak2' => $m2->toDateString(),
                    'tahun_pajak' => (int) $m1->format('Y'), 'jml_bayar' => $flow['pajak'],
                    'nilai_pajak' => $flow['pajak'], 'author' => 'admin', 'created' => $dt, 'status' => $statusFlag,
                ]);
            } elseif ($flow['kode'] === 'LIS') {
                DB::table('sptpd_listrik')->insert([
                    'npwpd' => $flow['npwpd'], 'no_sptpd' => $noSptpd, 'nama_perusahaan' => $flow['nama'],
                    'alamat' => $flow['alamat'], 'cara_hitung' => 1, 'tgl_diterima' => $dt->toDateString(),
                    'gol_tarif' => $flow['rek'], 'daya_listrik' => '200 KVA', 'pemakaian' => 450000,
                    'masa_pajak1' => $m1->toDateString(), 'masa_pajak2' => $m2->toDateString(),
                    'omset' => $flow['omset'], 'jml_bayar' => $flow['pajak'], 'tarif_pajak1' => $flow['tarif'],
                    'tahun_pajak' => (int) $m1->format('Y'), 'author' => 'admin', 'created' => $dt, 'status' => $statusFlag,
                ]);
            } elseif ($flow['kode'] === 'GAL') {
                DB::table('sptpd_galianc')->insert([
                    'npwpd' => $flow['npwpd'], 'no_sptpd' => $noSptpd, 'nama_perusahaan' => $flow['nama'],
                    'alamat' => $flow['alamat'], 'cara_hitung' => 1, 'tgl_diterima' => $dt->toDateString(),
                    'rekening' => $flow['rek'], 'masa_pajak1' => $m1->toDateString(), 'masa_pajak2' => $m2->toDateString(),
                    'omset' => $flow['omset'], 'tarif' => $flow['tarif'], 'jml_bayar' => $flow['pajak'],
                    'tahun_pajak' => (int) $m1->format('Y'), 'author' => 'admin', 'created' => $dt, 'status' => $statusFlag,
                ]);
            } elseif ($flow['kode'] === 'AIR') {
                DB::table('sptpd_air_bawah_tanah')->insert([
                    'npwpd' => $flow['npwpd'], 'no_sptpd' => $noSptpd, 'nama_perusahaan' => $flow['nama'],
                    'alamat' => $flow['alamat'], 'cara_hitung' => 2, 'tgl_diterima' => $dt->toDateString(),
                    'gol_air' => $flow['rek'], 'volume' => 12000, 'harga_dasar' => 17500,
                    'masa_pajak1' => $m1->toDateString(), 'masa_pajak2' => $m2->toDateString(),
                    'omset' => $flow['omset'], 'jml_bayar' => $flow['pajak'], 'author_session' => 'admin',
                    'created' => $dt, 'status' => $statusFlag,
                ]);
            }

            // Nota Hitung & Child
            DB::table('nota_hitung')->insert([
                'no_nota' => $noNota,
                'sptpd' => $noSptpd,
                'npwpd' => $flow['npwpd'],
                'cara_hitung' => 1,
                'nama_perusahaan' => $flow['nama'],
                'alamat_perusahaan' => $flow['alamat'],
                'masa_pajak1' => $m1->format('m'),
                'masa_pajak2' => $m2->format('m'),
                'tahun' => (int) $m1->format('Y'),
                'tgl' => $dt->toDateString(),
                'jumlah' => (string) $flow['pajak'],
                'nama_sptpd' => $flow['kode'],
                'author' => 'admin',
                'created' => $dt,
                'status' => 1,
                'tgl_tempo' => $dt->copy()->addDays(30)->toDateString(),
                'masa_pajak_1' => $m1->toDateString(),
                'masa_pajak_2' => $m2->toDateString(),
            ]);

            DB::table('nhp_child')->insert([
                'no_nota' => $noNota,
                'kd_rek' => $flow['rek'],
                'nm_rek' => $flow['nm_rek'],
                'dp' => $flow['omset'],
                'tarif' => $flow['tarif'],
                'kenaikan' => 0,
                'denda' => 0,
                'kompensasi' => 0,
                'bunga' => 0,
                'jumlah' => $flow['pajak'],
                'sptpd' => $noSptpd,
            ]);

            // SKPD & Child
            DB::table('skpd')->insert([
                'no_skpd' => $noSkpd,
                'nota_hitung' => $noNota,
                'npwpd' => $flow['npwpd'],
                'nama' => $flow['nama'],
                'alamat' => $flow['alamat'],
                'masa_pajak1' => $m1->format('m'),
                'masa_pajak2' => $m2->format('m'),
                'tahun' => $m1->format('Y'),
                'tgl_jth_tempo' => $dt->copy()->addDays(30)->toDateString(),
                'tgl' => $dt->toDateString(),
                'no_sptpd' => $noSptpd,
                'no_kohir' => $seq,
                'jumlah' => (string) $flow['pajak'],
                'kode_sptpd' => $flow['kode'],
                'created' => $dt,
                'author' => 'admin',
                'status' => $statusFlag,
                'tahun_transaksi' => (int) $m1->format('Y'),
                'id_ttd' => '1',
                'masa_pajak_1' => $m1->toDateString(),
                'masa_pajak_2' => $m2->toDateString(),
                'id_billing' => $idBilling,
            ]);

            DB::table('skpd_child')->insert([
                'skpd' => $noSkpd,
                'kd_rek' => $flow['rek'],
                'nm_rek' => $flow['nm_rek'],
                'dp' => (string) $flow['omset'],
                'tarif' => (string) $flow['tarif'],
                'kenaikan' => '0',
                'denda' => '0',
                'kompensasi' => '0',
                'bunga' => '0',
                'jumlah' => (string) $flow['pajak'],
            ]);

            // SSPD & Pembayaran for paid items
            if ($flow['paid']) {
                $noSspd = "{$seq}/SSPD/{$shortYear}";
                DB::table('sspd')->insert([
                    'no_sspd' => $noSspd,
                    'dasar_setoran' => 1,
                    'pembayaran' => $flow['channel'],
                    'tanggal' => $dt->copy()->addDays(5)->toDateString(),
                    'nomor' => $noSkpd,
                    'npwpd' => $flow['npwpd'],
                    'nama_perusahaan' => $flow['nama'],
                    'alamat_perusahaan' => $flow['alamat'],
                    'masa_pajak1' => $m1->format('m'),
                    'masa_pajak2' => $m2->format('m'),
                    'tahun_pajak' => (int) $m1->format('Y'),
                    'ketetapan' => $flow['pajak'],
                    'total_setoran' => $flow['pajak'],
                    'setoran' => $flow['pajak'],
                    'denda' => 0,
                    'created' => $dt->copy()->addDays(5),
                    'user_created' => 'bendahara',
                    'nota_hitung' => $noNota,
                    'status' => 1,
                    'kode_pajak' => $flow['kode'],
                    'tahun_transaksi' => (int) $m1->format('Y'),
                    'masa_pajak_1' => $m1->toDateString(),
                    'masa_pajak_2' => $m2->toDateString(),
                    'id_billing' => $idBilling,
                ]);

                DB::table('sspd_detail')->insert([
                    'no_sspd' => $noSspd,
                    'kode_rekening' => $flow['rek'],
                    'nama_rekening' => $flow['nm_rek'],
                    'dp' => $flow['omset'],
                    'tarif' => $flow['tarif'],
                    'denda' => 0,
                    'jumlah' => $flow['pajak'],
                ]);

                DB::table('pembayaran')->insert([
                    'no_sspd' => $noSspd,
                    'no_skpd' => $noSkpd,
                    'author' => 'bendahara',
                    'created' => $dt->copy()->addDays(5),
                    'jumlah' => $flow['pajak'],
                    'tgl_bayar' => $dt->copy()->addDays(5)->toDateString(),
                    'npwpd' => $flow['npwpd'],
                    'setoran_wp' => $flow['pajak'],
                    'kurang' => 0,
                    'lebih' => 0,
                ]);
            }
        }

        // 10. Phase 2 Reference & Sample Data (Lokasi Pasar, Tarif Retribusi, Penagihan, Retribusi, RKA & STS)
        foreach ([
            ['kode' => 'PSR-01', 'nm_lokasi' => 'Pasar Sentral Sanggau', 'tarif' => 150000],
            ['kode' => 'PSR-02', 'nm_lokasi' => 'Pasar Pujasera Kapuas', 'tarif' => 125000],
            ['kode' => 'PSR-03', 'nm_lokasi' => 'Pasar Sosok Tayan Hulu', 'tarif' => 100000],
        ] as $lp) {
            DB::table('lokasi_pasar')->updateOrInsert(['kode' => $lp['kode']], $lp);
        }

        foreach ([
            ['id_luas' => 'L1', 'nm_luas' => 'Kios Kecil (<= 10m2)', 'luas1' => 1, 'luas2' => 10, 'tarif' => 75000],
            ['id_luas' => 'L2', 'nm_luas' => 'Kios Sedang (11-25m2)', 'luas1' => 11, 'luas2' => 25, 'tarif' => 150000],
            ['id_luas' => 'L3', 'nm_luas' => 'Ruko / Gudang (> 25m2)', 'luas1' => 26, 'luas2' => 200, 'tarif' => 300000],
        ] as $tr) {
            DB::table('tarif_retribusi')->updateOrInsert(['id_luas' => $tr['id_luas']], $tr);
        }

        if (DB::table('stpd')->count() === 0) {
            DB::table('stpd')->insert([
                'no_stpd' => "000001/STPD/{$shortYear}",
                'no_skpd' => "000007.AIR.{$shortYear}",
                'npwpd' => '8.08.0000006.21.2101',
                'nama' => 'PT Agro Sawit Entikong',
                'alamat' => 'Jl. Lintas Malindo Km. 8, Entikong',
                'masa_pajak1' => $now->format('m'),
                'masa_pajak2' => $now->format('m'),
                'tahun' => (string) $year,
                'tanggal' => $now->toDateString(),
                'tanggal_tempo' => $now->copy()->addDays(15)->toDateString(),
                'no_kohir' => '000001',
                'jumlah' => 840000,
                'kd_sptpd' => 'AIR',
                'no_sptpd' => "000007/AIR/{$shortYear}",
                'status' => 0,
                'author' => 'admin',
                'created' => $now,
            ]);
            DB::table('stpd_child')->insert([
                'stpd' => "000001/STPD/{$shortYear}",
                'kd_rek' => '4.1.1.08.01',
                'nm_rek' => 'Sanksi Administrasi Pajak Air Tanah',
                'dp' => '42000000',
                'tarif' => '2',
                'denda' => '840000',
                'jumlah' => '840000',
            ]);
        }

        if (DB::table('skpdkb')->count() === 0) {
            DB::table('skpdkb')->insert([
                'nota_hitung' => "000008/NHP/GAL/{$shortYear}",
                'no_skpdkb' => "000001/KB/{$shortYear}",
                'npwpd' => '6.06.0000005.09.0901',
                'masa_pajak1' => $now->format('m'),
                'masa_pajak2' => $now->format('m'),
                'tahun' => $year,
                'tgl' => $now->toDateString(),
                'no_sptpd' => "000008/GAL/{$shortYear}",
                'tgl_tempo' => $now->copy()->addDays(30)->toDateString(),
                'dasar_pengenaan' => 96000000,
                'setoran' => 80000000,
                'jumlah' => 16000000,
                'kode_sptpd' => 'GAL',
                'status' => 0,
                'author' => 'admin',
                'created' => $now,
            ]);
        }

        if (DB::table('surat_tegur2')->count() === 0) {
            DB::table('surat_tegur2')->insert([
                'no_teguran' => "000001/TEG-I/{$shortYear}",
                'tgl_surat' => $now->toDateString(),
                'no_skpd' => "000007.AIR.{$shortYear}",
                'tgl_sk' => $now->toDateString(),
                'dasar_setoran' => 'SKPD',
                'npwpd' => '8.08.0000006.21.2101',
                'tahun' => (string) $year,
                'tgl_jatuh_tempo' => $now->copy()->addDays(7)->toDateString(),
                'created' => $now->toDateString(),
                'author' => 'admin',
                'modified' => $now,
                'jumlah' => 42000000,
                'denda' => 840000,
                'total' => 42840000,
                'kewajiban' => 'Segera melunasi ketetapan SKPD Pajak Air Tanah dalam 7 hari kalender.',
                'pemilik_pimpinan' => 'Yohanes Liem',
                'tunggakan' => "000007.AIR.{$shortYear}",
            ]);
        }

        if (DB::table('fiskal_reklame')->count() === 0) {
            DB::table('fiskal_reklame')->insert([
                'no_sspd' => "000006/SSPD/{$shortYear}",
                'no_skpd' => "000006.REK.{$shortYear}",
                'no_fiskal' => "FSK-REK-{$year}-0001",
                'jumlah' => 35000000,
                'tgl_bayar' => $now->copy()->subDays(12)->toDateString(),
                'npwpd' => '4.04.0000003.01.0101',
                'ttd' => 'Wellem Suherman, S.H.',
                'author' => 'admin',
                'created' => $now,
            ]);
        }

        if (DB::table('sptrd')->count() === 0) {
            $noSptrd = "000001/SPTRD/{$shortYear}";
            $noSkrd = "000001.SKRD.{$shortYear}";
            $noSsrd = "000001/SSRD/{$shortYear}";
            DB::table('sptrd')->insert([
                'no_sptrd' => $noSptrd, 'masa_pajak1' => $now->format('m'), 'masa_pajak2' => $now->format('m'),
                'tahun' => $year, 'tahun2' => $year, 'jumlah' => '450000',
                'npwpd' => '2.02.0000002.01.0102', 'author' => 'admin', 'created' => $now, 'status' => 1, 'tanggal' => $now->toDateString(),
            ]);
            DB::table('sptrd_child')->insert([
                'no_sptrd' => $noSptrd, 'kd_rek' => '4.1.2.01.01', 'nm_rek' => 'Retribusi Pelayanan Pasar',
                'dp' => 450000, 'tarif' => 100, 'jumlah' => 450000,
            ]);
            DB::table('skrd')->insert([
                'no_skrd' => $noSkrd, 'no_sptrd' => $noSptrd, 'npwpd' => '2.02.0000002.01.0102',
                'nama' => 'RM Pondok Kapuas', 'alamat' => 'Jl. R.E. Martadinata No. 9, Ilir Kota',
                'masa_pajak1' => $now->format('m'), 'masa_pajak2' => $now->format('m'),
                'tahun' => (string) $year, 'tgl' => $now->toDateString(), 'tgl_jth_tempo' => $now->copy()->addDays(30)->toDateString(),
                'lokasi_pasar' => 'PSR-01', 'jumlah' => '450000', 'kode_sptpd' => 'RET', 'status' => 1,
                'author' => 'admin', 'created' => $now,
            ]);
            DB::table('skrd_child')->insert([
                'skrd' => $noSkrd, 'kd_rek' => '4.1.2.01.01', 'nm_rek' => 'Retribusi Pelayanan Pasar',
                'dp' => '450000', 'tarif' => '100', 'jumlah' => '450000',
            ]);
            DB::table('ssrd')->insert([
                'no_ssrd' => $noSsrd, 'dasar_setoran' => 1, 'pembayaran' => '1',
                'tanggal' => $now->toDateString(), 'nomor' => $noSkrd, 'npwpd' => '2.02.0000002.01.0102',
                'nama_perusahaan' => 'RM Pondok Kapuas', 'tahun_pajak' => $year,
                'ketetapan' => 450000, 'setoran' => 450000, 'total_setoran' => 450000, 'denda' => 0,
                'status' => 1, 'user_created' => 'bendahara', 'created' => $now,
            ]);
            DB::table('ssrd_detail')->insert([
                'no_ssrd' => $noSsrd, 'kode_rekening' => '4.1.2.01.01', 'nama_rekening' => 'Retribusi Pelayanan Pasar',
                'dp' => 450000, 'tarif' => 100, 'denda' => 0, 'jumlah' => 450000,
            ]);
            DB::table('pembayaran_ret')->insert([
                'no_ssrd' => $noSsrd, 'no_skrd' => $noSkrd, 'no_tbp' => $noSsrd,
                'author' => 'bendahara', 'created' => $now, 'jumlah' => 450000, 'tgl_bayar' => $now->toDateString(),
                'npwpd' => '2.02.0000002.01.0102', 'setoran_wp' => 450000, 'kurang' => 0, 'lebih' => 0,
            ]);
        }

        if (DB::table('trdrka')->count() === 0) {
            DB::table('trdrka')->insert([
                ['no_trdrka' => "RKA-{$year}-01", 'kd_skpd' => '4.04.01', 'nm_skpd' => 'Bapenda Kab. Sanggau', 'kd_kegiatan' => '4.04.01.01', 'nm_kegiatan' => 'Pengelolaan Pajak Hotel & Restoran', 'kd_rek5' => '4.1.1.01', 'nm_rek5' => 'Pajak Hotel', 'nilai' => 850000000, 'nilai_ubah' => 850000000, 'sumber' => 'PAD', 'input' => $now->toDateString()],
                ['no_trdrka' => "RKA-{$year}-02", 'kd_skpd' => '4.04.01', 'nm_skpd' => 'Bapenda Kab. Sanggau', 'kd_kegiatan' => '4.04.01.02', 'nm_kegiatan' => 'Pengelolaan Pajak Penerangan Jalan', 'kd_rek5' => '4.1.1.05', 'nm_rek5' => 'Pajak Penerangan Jalan', 'nilai' => 12500000000, 'nilai_ubah' => 12500000000, 'sumber' => 'PAD', 'input' => $now->toDateString()],
            ]);
        }

        if (DB::table('hsts')->count() === 0) {
            $noSts = "0001/STS/BPD/{$shortYear}";
            DB::table('hsts')->insert([
                'nosts' => $noSts, 'tglsts' => $now->toDateString(), 'bank' => 'BPD KALBAR',
                'norek' => '1001.002345.01', 'jumlah' => 18500000,
            ]);
            DB::table('dsts')->insert([
                'nosts' => $noSts, 'no_sspd' => "000005/SSPD/{$shortYear}",
                'kdrek' => '4.1.1.01.07', 'uraian' => 'Setoran Pajak Hotel Melati Kapuas Indah', 'jumlah' => 18500000,
            ]);
            DB::table('trhkasin_pkd')->insert([
                'no_sts' => $noSts, 'no_bukti' => $noSts, 'kd_skpd' => '4.04.01',
                'tgl_sts' => $now->toDateString(), 'keterangan' => 'Penyetoran Kas Daerah Pajak Hotel',
                'total' => 18500000, 'kd_bank' => 'BPD', 'status' => '1',
            ]);
            DB::table('trdkasin_pkd')->insert([
                'kd_skpd' => '4.04.01', 'no_sts' => $noSts, 'kd_rek5' => '4.1.1.01', 'rupiah' => 18500000,
            ]);
        }
    }
}
