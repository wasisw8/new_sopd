<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // === 1. Penagihan & Ketetapan Lanjutan ===
        if (! Schema::hasTable('stpd')) {
            Schema::create('stpd', function (Blueprint $table) {
                $table->increments('id');
                $table->string('no_stpd', 30)->nullable()->index();
                $table->string('no_skpd', 30)->nullable()->index();
                $table->string('npwpd', 30)->nullable()->index();
                $table->string('nama', 100)->nullable();
                $table->text('alamat')->nullable();
                $table->string('masa_pajak1', 3)->nullable();
                $table->string('masa_pajak2', 3)->nullable();
                $table->string('tahun', 5)->nullable();
                $table->date('tanggal_tempo')->nullable();
                $table->date('tanggal')->nullable();
                $table->string('no_kohir', 30)->nullable();
                $table->bigInteger('jumlah')->nullable();
                $table->string('author', 30)->nullable();
                $table->dateTime('created')->nullable();
                $table->dateTime('modified')->nullable();
                $table->string('kd_sptpd', 5)->nullable();
                $table->string('no_sptpd', 30)->nullable();
                $table->integer('status')->nullable()->default(0);
            });
        }

        if (! Schema::hasTable('stpd_child')) {
            Schema::create('stpd_child', function (Blueprint $table) {
                $table->increments('id');
                $table->string('stpd', 30)->nullable()->index();
                $table->string('kd_rek', 30)->nullable();
                $table->string('nm_rek', 150)->nullable();
                $table->string('dp', 30)->nullable();
                $table->string('tarif', 30)->nullable();
                $table->string('kenaikan', 30)->nullable();
                $table->string('denda', 30)->nullable();
                $table->string('kompensasi', 30)->nullable();
                $table->string('bunga', 30)->nullable();
                $table->string('jumlah', 30)->nullable();
                $table->text('ket')->nullable();
            });
        }

        if (! Schema::hasTable('skpdkb')) {
            Schema::create('skpdkb', function (Blueprint $table) {
                $table->increments('id');
                $table->string('nota_hitung', 50)->nullable();
                $table->string('no_skpdkb', 50)->nullable()->index();
                $table->string('npwpd', 50)->nullable()->index();
                $table->string('masa_pajak1', 3)->nullable();
                $table->string('masa_pajak2', 3)->nullable();
                $table->integer('tahun')->nullable();
                $table->date('tgl')->nullable();
                $table->string('no_sptpd', 50)->nullable();
                $table->date('tgl_tempo')->nullable();
                $table->bigInteger('dasar_pengenaan')->nullable();
                $table->bigInteger('setoran')->nullable();
                $table->double('jumlah')->nullable();
                $table->string('author', 50)->nullable();
                $table->dateTime('created')->nullable();
                $table->dateTime('modified')->nullable();
                $table->string('kode_sptpd', 30)->nullable();
                $table->integer('status')->nullable()->default(0);
            });
        }

        if (! Schema::hasTable('skpdkb_child')) {
            Schema::create('skpdkb_child', function (Blueprint $table) {
                $table->increments('id');
                $table->string('skpdkb', 30)->nullable()->index();
                $table->string('kd_rek', 30)->nullable();
                $table->string('nm_rek', 150)->nullable();
                $table->double('dp')->nullable();
                $table->float('tarif')->nullable();
                $table->float('kenaikan')->nullable();
                $table->float('denda')->nullable();
                $table->float('kompensasi')->nullable();
                $table->float('bunga')->nullable();
                $table->double('jumlah')->nullable();
                $table->text('ket')->nullable();
            });
        }

        if (! Schema::hasTable('skpdkbt')) {
            Schema::create('skpdkbt', function (Blueprint $table) {
                $table->increments('id');
                $table->string('no_skpdkbt', 50)->nullable()->index();
                $table->string('nota', 50)->nullable();
                $table->string('npwpd', 50)->nullable()->index();
                $table->string('masa_pajak1', 3)->nullable();
                $table->string('masa_pajak2', 3)->nullable();
                $table->integer('tahun')->nullable();
                $table->date('jatuh_tempo')->nullable();
                $table->double('setoran')->nullable();
                $table->double('dasar_pajak')->nullable();
                $table->string('no_sptpd', 50)->nullable();
                $table->date('tanggal')->nullable();
                $table->double('jumlah')->nullable();
                $table->double('kenaikan')->nullable();
                $table->double('denda')->nullable();
                $table->double('kompensasi')->nullable();
                $table->double('total')->nullable();
                $table->string('kode_sptpd', 10)->nullable();
                $table->dateTime('created')->nullable();
                $table->dateTime('modified')->nullable();
                $table->string('user_created', 50)->nullable();
                $table->string('user_modified', 50)->nullable();
                $table->integer('status')->nullable()->default(0);
            });
        }

        if (! Schema::hasTable('skpdkbt_detail')) {
            Schema::create('skpdkbt_detail', function (Blueprint $table) {
                $table->increments('id');
                $table->string('no_skpdkbt', 50)->nullable()->index();
                $table->string('kd_rek', 50)->nullable();
                $table->string('nm_rek', 150)->nullable();
                $table->double('dp')->nullable();
                $table->double('tarif')->nullable();
                $table->double('kenaikan')->nullable();
                $table->double('denda')->nullable();
                $table->double('kompensasi')->nullable();
                $table->double('bunga')->nullable();
                $table->double('jumlah')->nullable();
            });
        }

        if (! Schema::hasTable('skpdlb')) {
            Schema::create('skpdlb', function (Blueprint $table) {
                $table->increments('id');
                $table->string('no_skpdlb', 30)->nullable()->index();
                $table->string('no_skpd', 50)->nullable();
                $table->date('tgl')->nullable();
                $table->string('no_sspd', 50)->nullable();
                $table->string('npwpd', 50)->nullable()->index();
                $table->string('sk_bupati', 50)->nullable();
                $table->string('bulan', 3)->nullable();
                $table->date('tgl_sk')->nullable();
                $table->bigInteger('pajak_terhutang')->nullable();
                $table->string('masa_pajak1', 3)->nullable();
                $table->string('masa_pajak2', 3)->nullable();
                $table->integer('tahun')->nullable();
                $table->date('tgl_tempo')->nullable();
                $table->bigInteger('jumlah')->nullable();
                $table->bigInteger('jumlah_setoran')->nullable();
                $table->bigInteger('setoran_wp')->nullable();
                $table->bigInteger('jumlah_lebih')->nullable();
                $table->bigInteger('jumlah_kurang')->nullable();
                $table->string('author', 30)->nullable();
                $table->dateTime('created')->nullable();
                $table->dateTime('modified')->nullable();
                $table->integer('status')->nullable()->default(0);
            });
        }

        if (! Schema::hasTable('skpdlb_detail')) {
            Schema::create('skpdlb_detail', function (Blueprint $table) {
                $table->increments('id');
                $table->string('skpdlb', 30)->nullable()->index();
                $table->string('kd_rek', 30)->nullable();
                $table->string('nm_rek', 150)->nullable();
                $table->bigInteger('jumlah')->nullable();
                $table->bigInteger('kenaikan')->nullable();
                $table->bigInteger('denda')->nullable();
                $table->bigInteger('bunga')->nullable();
                $table->bigInteger('kompensasi')->nullable();
            });
        }

        if (! Schema::hasTable('skpdn')) {
            Schema::create('skpdn', function (Blueprint $table) {
                $table->increments('id');
                $table->string('nota_hitung', 50)->nullable();
                $table->string('no_skpdn', 50)->nullable()->index();
                $table->date('tgl')->nullable();
                $table->string('npwpd', 50)->nullable()->index();
                $table->string('kd_rek', 25)->nullable();
                $table->string('nm_rek', 150)->nullable();
                $table->bigInteger('dasar_pengenaan')->nullable();
                $table->bigInteger('pajak_terhutang')->nullable();
                $table->date('tgl_tempo')->nullable();
                $table->bigInteger('kompensasi')->nullable();
                $table->bigInteger('setoran')->nullable();
                $table->bigInteger('lain2')->nullable();
                $table->bigInteger('pokok')->nullable();
                $table->bigInteger('bunga')->nullable();
                $table->bigInteger('kenaikan')->nullable();
                $table->integer('tahun')->nullable();
                $table->string('author', 30)->nullable();
                $table->dateTime('created')->nullable();
                $table->dateTime('modified')->nullable();
            });
        }

        if (! Schema::hasTable('skpdt')) {
            Schema::create('skpdt', function (Blueprint $table) {
                $table->increments('id');
                $table->string('no_skpdt', 30)->nullable()->index();
                $table->string('no_nota', 30)->nullable();
                $table->string('no_sptpd', 30)->nullable();
                $table->string('npwpd', 30)->nullable();
                $table->string('nama', 100)->nullable();
                $table->text('alamat')->nullable();
                $table->string('masa_pajak1', 3)->nullable();
                $table->string('masa_pajak2', 3)->nullable();
                $table->integer('tahun')->nullable();
                $table->string('no_kohir', 30)->nullable();
                $table->date('tgl')->nullable();
                $table->date('tgl_tempo')->nullable();
                $table->bigInteger('jumlah')->nullable();
                $table->string('nama_sptpd', 5)->nullable();
                $table->string('author', 30)->nullable();
                $table->dateTime('created')->nullable();
                $table->dateTime('modified')->nullable();
            });
        }

        if (! Schema::hasTable('skpdt_child')) {
            Schema::create('skpdt_child', function (Blueprint $table) {
                $table->increments('id');
                $table->string('skpdt', 30)->nullable();
                $table->string('kd_rek', 30)->nullable();
                $table->string('nm_rek', 150)->nullable();
                $table->double('dp')->nullable();
                $table->float('tarif')->nullable();
                $table->float('kenaikan')->nullable();
                $table->float('denda')->nullable();
                $table->float('kompensasi')->nullable();
                $table->float('bunga')->nullable();
                $table->double('jumlah')->nullable();
                $table->text('ket')->nullable();
            });
        }

        if (! Schema::hasTable('surat_tegur')) {
            Schema::create('surat_tegur', function (Blueprint $table) {
                $table->increments('id_surat_tegur');
                $table->string('no_teguran', 50);
                $table->string('no_surat', 50)->nullable();
                $table->date('tgl_surat');
                $table->string('npwpd', 30);
                $table->string('npwpd_pemilik', 30)->nullable();
                $table->string('tahun', 25);
                $table->string('jenis_pajak', 50)->nullable();
                $table->string('pemilik_pimpinan', 60)->nullable();
                $table->date('created');
                $table->string('author', 25);
                $table->dateTime('modified');
            });
        }

        foreach (['surat_tegur2', 'surat_tegur3', 'surat_tegur4'] as $tbl) {
            if (! Schema::hasTable($tbl)) {
                Schema::create($tbl, function (Blueprint $table) use ($tbl) {
                    $table->increments('id_surat_tegur');
                    $table->string('no_teguran', 50);
                    $table->date('tgl_surat');
                    $table->string('no_skpd', 50);
                    $table->date('tgl_sk');
                    $table->string('dasar_setoran', 15);
                    $table->string('npwpd', 30);
                    $table->string('tahun', 25);
                    $table->date('tgl_jatuh_tempo');
                    $table->date('created');
                    $table->string('author', 25);
                    $table->dateTime('modified');
                    $table->bigInteger('jumlah')->nullable();
                    $table->bigInteger('denda')->nullable();
                    $table->bigInteger('total')->nullable();
                    $table->text('kewajiban')->nullable();
                    $table->string('pemilik_pimpinan', 60)->nullable();
                    $table->string('tunggakan', 50)->nullable();
                    if ($tbl === 'surat_tegur2') {
                        $table->string('nomor_teguran', 50)->nullable();
                    }
                    if (in_array($tbl, ['surat_tegur3', 'surat_tegur4'], true)) {
                        $table->string('no_tegur_1', 30)->nullable();
                        $table->date('tgl_surat2')->nullable();
                    }
                    if ($tbl === 'surat_tegur4') {
                        $table->string('no_tegur_2', 30)->nullable();
                        $table->date('tgl_surat3')->nullable();
                    }
                });
            }
        }

        if (! Schema::hasTable('surat_paksa')) {
            Schema::create('surat_paksa', function (Blueprint $table) {
                $table->increments('id_surat_paksa');
                $table->string('nomor', 50);
                $table->date('tanggal');
                $table->string('no_surat_tegur', 50);
                $table->date('tanggal_st');
                $table->string('no_sk', 30);
                $table->string('penerima', 60);
                $table->text('alamat_penerima');
                $table->string('biaya_harian', 25);
                $table->string('biaya_perjalanan', 100);
                $table->text('keterangan');
                $table->dateTime('created');
                $table->string('author', 25);
                $table->dateTime('modified');
                $table->integer('tahun')->nullable();
                $table->string('npwpd', 30)->nullable();
            });
        }

        if (! Schema::hasTable('fiskal_reklame')) {
            Schema::create('fiskal_reklame', function (Blueprint $table) {
                $table->increments('id');
                $table->string('no_sspd', 50)->nullable();
                $table->string('no_skpd', 50)->nullable();
                $table->string('no_fiskal', 100)->nullable();
                $table->string('author', 50)->nullable();
                $table->dateTime('created')->nullable();
                $table->dateTime('modified')->nullable();
                $table->bigInteger('jumlah')->nullable();
                $table->date('tgl_bayar')->nullable();
                $table->string('npwpd', 30)->nullable();
                $table->string('ttd', 200)->nullable();
            });
        }

        // === 2. Retribusi Daerah ===
        if (! Schema::hasTable('lokasi_pasar')) {
            Schema::create('lokasi_pasar', function (Blueprint $table) {
                $table->increments('id');
                $table->string('kode', 30)->nullable();
                $table->string('nm_lokasi', 200)->nullable();
                $table->bigInteger('tarif')->nullable();
            });
        }

        if (! Schema::hasTable('tarif_retribusi')) {
            Schema::create('tarif_retribusi', function (Blueprint $table) {
                $table->increments('id');
                $table->string('id_luas', 10)->nullable();
                $table->string('nm_luas', 60)->nullable();
                $table->decimal('luas1', 10, 0)->nullable();
                $table->decimal('luas2', 10, 0)->nullable();
                $table->decimal('tarif', 12, 0)->nullable();
            });
        }

        if (! Schema::hasTable('sptrd')) {
            Schema::create('sptrd', function (Blueprint $table) {
                $table->increments('id');
                $table->string('no_sptrd', 30)->default('')->index();
                $table->string('masa_pajak1', 3)->nullable();
                $table->string('masa_pajak2', 3)->nullable();
                $table->integer('tahun')->nullable();
                $table->integer('tahun2')->nullable();
                $table->string('jumlah', 30)->nullable();
                $table->string('npwpd', 30)->nullable()->index();
                $table->string('author', 30)->nullable();
                $table->dateTime('created')->nullable();
                $table->dateTime('modified')->nullable();
                $table->integer('status')->nullable()->default(0);
                $table->date('tanggal')->nullable();
            });
        }

        if (! Schema::hasTable('sptrd_child')) {
            Schema::create('sptrd_child', function (Blueprint $table) {
                $table->increments('id');
                $table->string('no_sptrd', 50)->nullable()->index();
                $table->string('kd_rek', 25)->nullable();
                $table->string('nm_rek', 150)->nullable();
                $table->bigInteger('dp')->nullable();
                $table->integer('tarif')->nullable();
                $table->bigInteger('jumlah')->nullable();
            });
        }

        if (! Schema::hasTable('skrd')) {
            Schema::create('skrd', function (Blueprint $table) {
                $table->increments('id');
                $table->string('no_skrd', 30)->nullable()->unique();
                $table->string('nota_hitung', 30)->nullable();
                $table->string('npwpd', 30)->nullable()->index();
                $table->string('nama', 100)->nullable();
                $table->text('alamat')->nullable();
                $table->string('nm_pemilik', 60)->nullable();
                $table->text('alamat_pemilik')->nullable();
                $table->string('masa_pajak1', 2)->nullable();
                $table->string('masa_pajak2', 2)->nullable();
                $table->date('ms_tgl_pajak1')->nullable();
                $table->date('ms_tgl_pajak2')->nullable();
                $table->string('tahun', 4)->nullable();
                $table->string('tahun2', 4)->nullable();
                $table->date('tgl_jth_tempo')->nullable();
                $table->date('tgl')->nullable();
                $table->date('tgl_terima')->nullable();
                $table->integer('cara_hitung')->nullable();
                $table->string('no_sptrd', 30)->nullable();
                $table->string('no_kohir', 15)->nullable();
                $table->string('lokasi_pasar', 10)->nullable();
                $table->string('jumlah', 20)->nullable();
                $table->string('kode_sptpd', 10)->nullable();
                $table->string('keperluan', 100)->nullable();
                $table->dateTime('created')->nullable();
                $table->string('author', 25)->nullable();
                $table->dateTime('modified')->nullable();
                $table->string('petugas_input', 30)->nullable();
                $table->integer('status')->nullable()->default(0);
                $table->integer('tahun_transaksi')->nullable();
                $table->string('indeks_kawasan', 10)->nullable();
                $table->string('indeks_gangguan', 10)->nullable();
                $table->decimal('volume', 10, 0)->nullable();
            });
        }

        if (! Schema::hasTable('skrd_child')) {
            Schema::create('skrd_child', function (Blueprint $table) {
                $table->increments('id');
                $table->string('skrd', 30)->nullable()->index();
                $table->string('kd_rek', 30)->nullable();
                $table->string('nm_rek', 150)->nullable();
                $table->string('dp', 30)->nullable()->default('0');
                $table->string('tarif', 30)->nullable();
                $table->string('kenaikan', 30)->nullable()->default('0');
                $table->string('denda', 30)->nullable()->default('0');
                $table->string('kompensasi', 30)->nullable()->default('0');
                $table->string('bunga', 30)->nullable()->default('0');
                $table->string('jumlah', 30)->nullable();
                $table->text('ket')->nullable();
            });
        }

        if (! Schema::hasTable('ssrd')) {
            Schema::create('ssrd', function (Blueprint $table) {
                $table->increments('id');
                $table->string('no_ssrd', 30)->nullable()->index();
                $table->integer('dasar_setoran')->nullable();
                $table->string('pembayaran', 5)->nullable();
                $table->date('tanggal')->nullable();
                $table->string('nomor', 30)->nullable();
                $table->string('npwpd', 50)->nullable();
                $table->string('nama_perusahaan', 100)->nullable();
                $table->text('alamat_perusahaan')->nullable();
                $table->string('nama_pemilik', 60)->nullable();
                $table->text('alamat_pemilik')->nullable();
                $table->string('masa_pajak1', 30)->nullable();
                $table->string('masa_pajak2', 30)->nullable();
                $table->integer('tahun_pajak')->nullable();
                $table->integer('tahun_pajak2')->nullable();
                $table->text('keterangan')->nullable();
                $table->bigInteger('ketetapan')->nullable()->default(0);
                $table->bigInteger('setoran')->nullable()->default(0);
                $table->bigInteger('kurang')->nullable()->default(0);
                $table->bigInteger('total_setoran')->nullable();
                $table->integer('persen')->nullable()->default(0);
                $table->dateTime('created')->nullable();
                $table->dateTime('modified')->nullable();
                $table->string('user_created', 50)->nullable();
                $table->string('user_modified', 50)->nullable();
                $table->string('nota_hitung', 50)->nullable();
                $table->integer('status')->nullable()->default(0);
                $table->string('no_transaksi', 100)->nullable();
                $table->string('kode_bank', 100)->nullable();
                $table->string('kode_atm_teller', 100)->nullable();
                $table->string('kode_cabang', 100)->nullable();
                $table->string('kode_pajak', 5)->nullable();
                $table->bigInteger('denda')->nullable()->default(0);
                $table->integer('tahun_transaksi')->nullable();
                $table->string('lokasi_pasar', 10)->nullable();
                $table->string('indeks_kawasan', 10)->nullable();
                $table->string('indeks_gangguan', 10)->nullable();
                $table->integer('volume')->nullable();
            });
        }

        if (! Schema::hasTable('ssrd_detail')) {
            Schema::create('ssrd_detail', function (Blueprint $table) {
                $table->increments('id');
                $table->string('no_ssrd', 30)->nullable()->index();
                $table->string('kode_rekening', 30)->nullable();
                $table->text('nama_rekening')->nullable();
                $table->double('dp')->nullable();
                $table->double('tarif')->nullable();
                $table->double('kenaikan')->nullable();
                $table->double('denda')->nullable();
                $table->double('kompensasi')->nullable();
                $table->double('bunga')->nullable();
                $table->double('jumlah')->nullable();
            });
        }

        if (! Schema::hasTable('pembayaran_ret')) {
            Schema::create('pembayaran_ret', function (Blueprint $table) {
                $table->increments('id');
                $table->string('no_ssrd', 50)->nullable();
                $table->string('no_skrd', 50)->nullable();
                $table->string('no_tbp', 50)->nullable();
                $table->string('author', 50)->nullable();
                $table->dateTime('created')->nullable();
                $table->dateTime('modified')->nullable();
                $table->bigInteger('jumlah')->nullable();
                $table->date('tgl_bayar')->nullable();
                $table->string('npwpd', 30)->nullable();
                $table->bigInteger('setoran_wp')->nullable();
                $table->bigInteger('kurang')->nullable();
                $table->bigInteger('lebih')->nullable();
            });
        }

        // === 3. Realisasi STS / Bend-17 & Anggaran ===
        if (! Schema::hasTable('hsts')) {
            Schema::create('hsts', function (Blueprint $table) {
                $table->string('nosts', 25)->primary();
                $table->date('tglsts');
                $table->string('bank', 30);
                $table->string('norek', 30);
                $table->decimal('jumlah', 17, 0);
            });
        }

        if (! Schema::hasTable('dsts')) {
            Schema::create('dsts', function (Blueprint $table) {
                $table->increments('id');
                $table->string('nosts', 25)->index();
                $table->string('no_sspd', 30);
                $table->string('kdrek', 25);
                $table->string('uraian', 150);
                $table->decimal('jumlah', 15, 0);
            });
        }

        if (! Schema::hasTable('trdrka')) {
            Schema::create('trdrka', function (Blueprint $table) {
                $table->increments('id');
                $table->string('no_trdrka', 150)->nullable();
                $table->string('kd_skpd', 15)->nullable();
                $table->string('nm_skpd', 200)->nullable();
                $table->string('kd_kegiatan', 30)->nullable();
                $table->string('nm_kegiatan', 200)->nullable();
                $table->string('kd_rek5', 20)->nullable();
                $table->string('nm_rek5', 200)->nullable();
                $table->decimal('nilai', 20, 2)->nullable();
                $table->decimal('nilai_ubah', 20, 2)->nullable();
                $table->string('sumber', 100)->nullable();
                $table->date('input')->nullable();
            });
        }

        if (! Schema::hasTable('trhkasin_pkd')) {
            Schema::create('trhkasin_pkd', function (Blueprint $table) {
                $table->string('no_sts', 25)->primary();
                $table->string('no_bukti', 25)->nullable();
                $table->string('kd_skpd', 15)->default('4.04.01');
                $table->date('tgl_sts')->nullable();
                $table->string('keterangan', 250)->nullable();
                $table->decimal('total', 18, 0)->nullable();
                $table->string('kd_bank', 10)->nullable();
                $table->string('kd_kegiatan', 25)->nullable();
                $table->string('jns_trans', 10)->nullable();
                $table->string('rek_bank', 30)->nullable();
                $table->string('no_kas', 25)->nullable();
                $table->date('tgl_kas')->nullable();
                $table->string('no_cek', 15)->nullable();
                $table->string('status', 10)->nullable();
                $table->string('sumber', 5)->nullable();
            });
        }

        if (! Schema::hasTable('trdkasin_pkd')) {
            Schema::create('trdkasin_pkd', function (Blueprint $table) {
                $table->increments('id');
                $table->string('kd_skpd', 50)->default('4.04.01');
                $table->string('no_sts', 25)->index();
                $table->string('kd_rek5', 25)->nullable();
                $table->decimal('rupiah', 18, 2)->nullable()->default(0);
                $table->string('kd_kegiatan', 25)->nullable();
            });
        }
    }

    public function down(): void
    {
        foreach ([
            'trdkasin_pkd', 'trhkasin_pkd', 'trdrka', 'dsts', 'hsts',
            'pembayaran_ret', 'ssrd_detail', 'ssrd', 'skrd_child', 'skrd',
            'sptrd_child', 'sptrd', 'tarif_retribusi', 'lokasi_pasar',
            'fiskal_reklame', 'surat_paksa', 'surat_tegur4', 'surat_tegur3', 'surat_tegur2', 'surat_tegur',
            'skpdt_child', 'skpdt', 'skpdn', 'skpdlb_detail', 'skpdlb',
            'skpdkbt_detail', 'skpdkbt', 'skpdkb_child', 'skpdkb', 'stpd_child', 'stpd',
        ] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
