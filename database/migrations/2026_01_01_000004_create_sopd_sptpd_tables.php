<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('sptpd')) {
            Schema::create('sptpd', function (Blueprint $table) {
                $table->string('no_sptpd', 30)->primary();
                $table->string('masa_pajak1', 3)->nullable()->index();
                $table->string('masa_pajak2', 3)->nullable()->index();
                $table->integer('tahun')->nullable();
                $table->integer('tahun2')->nullable();
                $table->string('jumlah', 30)->nullable();
                $table->string('npwpd', 30)->nullable()->index();
                $table->string('author', 30)->nullable();
                $table->dateTime('created')->nullable();
                $table->dateTime('modified')->nullable();
                $table->integer('status')->nullable()->default(0);
                $table->date('tanggal')->nullable();
                $table->date('masa_pajak_1')->nullable();
                $table->date('masa_pajak_2')->nullable();
                $table->decimal('id_billing', 20, 0)->nullable();
            });
        }

        if (! Schema::hasTable('sptpd_child')) {
            Schema::create('sptpd_child', function (Blueprint $table) {
                $table->increments('id');
                $table->string('no_sptpd', 50)->nullable()->index();
                $table->string('kd_rek', 25)->nullable();
                $table->string('nm_rek', 150)->nullable();
                $table->bigInteger('dp')->nullable();
                $table->integer('tarif')->nullable();
                $table->bigInteger('jumlah')->nullable();
            });
        }

        if (! Schema::hasTable('sptpd_hotel')) {
            Schema::create('sptpd_hotel', function (Blueprint $table) {
                $table->increments('id');
                $table->string('npwpd', 30)->nullable()->index();
                $table->string('no_sptpd', 30)->nullable()->index();
                $table->string('jns', 20)->nullable();
                $table->text('ket_insidentil')->nullable();
                $table->string('nama_perusahaan', 100)->nullable();
                $table->text('alamat')->nullable();
                $table->integer('cara_hitung')->nullable();
                $table->date('tgl_diterima')->nullable();
                $table->integer('thn')->nullable();
                $table->string('petugas', 30)->nullable();
                $table->string('gol_hotel', 25)->nullable();
                $table->date('masa_pajak1')->nullable();
                $table->date('masa_pajak2')->nullable();
                $table->bigInteger('omset')->nullable();
                $table->bigInteger('jml_bayar')->nullable();
                $table->string('author', 25)->nullable();
                $table->dateTime('created')->nullable();
                $table->dateTime('modified')->nullable();
                $table->integer('status')->default(0);
                $table->string('ket_pajak', 30)->nullable();
                $table->string('ket_inap', 250)->nullable();
                $table->string('kls_kamar', 100)->nullable();
                $table->bigInteger('tarif_kamar')->nullable();
                $table->string('jml_kamar', 30)->nullable();
                $table->string('kas_register', 8)->nullable();
                $table->string('pembukuan_pencatatan', 8)->nullable();
                $table->date('tgl_tempo')->nullable();
            });
        }

        if (! Schema::hasTable('sptpd_restoran')) {
            Schema::create('sptpd_restoran', function (Blueprint $table) {
                $table->increments('id');
                $table->string('npwpd', 30)->nullable()->index();
                $table->string('no_sptpd', 30)->nullable()->index();
                $table->integer('jns')->nullable();
                $table->string('nama', 100)->nullable();
                $table->text('alamat')->nullable();
                $table->integer('cara_hitung')->nullable();
                $table->date('tgl_diterima')->nullable();
                $table->string('gol_restoran', 25)->nullable();
                $table->date('masa_pajak1')->nullable();
                $table->date('masa_pajak2')->nullable();
                $table->string('thn_pajak', 4)->nullable();
                $table->string('masa_pajak_tgl1', 3)->nullable();
                $table->string('masa_pajak_tgl2', 3)->nullable();
                $table->string('jns_spt', 10)->nullable();
                $table->string('ket_insidentil', 100)->nullable();
                $table->bigInteger('jml_bayar')->nullable();
                $table->string('petugas', 30)->nullable();
                $table->string('author', 25)->nullable();
                $table->dateTime('created')->nullable();
                $table->dateTime('modified')->nullable();
                $table->integer('status')->nullable()->default(0);
                $table->bigInteger('omset')->nullable();
                $table->string('ket_pajak', 50)->nullable();
                $table->integer('meja')->nullable();
                $table->integer('kursi')->nullable();
                $table->integer('jml_pengunjung')->nullable();
                $table->string('register', 5)->nullable();
                $table->string('pembukuan_pencatatan', 5)->nullable();
                $table->date('tgl_tempo')->nullable();
            });
        }

        if (! Schema::hasTable('sptpd_reklame')) {
            Schema::create('sptpd_reklame', function (Blueprint $table) {
                $table->increments('id');
                $table->string('npwpd', 30)->nullable()->index();
                $table->string('no_sptpd', 30)->nullable()->index();
                $table->string('perusahaan', 150)->nullable();
                $table->text('alamat')->nullable();
                $table->date('tgl_diterima')->nullable();
                $table->integer('cara_hitung')->nullable();
                $table->string('sifat_reklame', 20)->nullable();
                $table->decimal('idx_lokasi', 10, 2)->nullable();
                $table->decimal('idx_tinggi', 10, 2)->nullable();
                $table->string('judul', 255)->nullable();
                $table->decimal('idx_lebar', 10, 2)->nullable();
                $table->integer('ketetapan')->nullable();
                $table->string('waktu_pasang', 20)->nullable();
                $table->integer('selama')->nullable();
                $table->integer('luas')->nullable();
                $table->decimal('idx_sudut', 10, 2)->nullable();
                $table->double('jml_bayar')->nullable();
                $table->double('nilai_pajak')->nullable();
                $table->string('author', 25)->nullable();
                $table->string('author_updated', 30)->nullable();
                $table->dateTime('created')->nullable();
                $table->dateTime('modified')->nullable();
                $table->date('masa_pajak1')->nullable();
                $table->date('masa_pajak2')->nullable();
                $table->integer('tahun_pajak')->nullable();
                $table->string('bulan1', 2)->nullable();
                $table->string('bulan2', 2)->nullable();
                $table->integer('status')->nullable()->default(0);
                $table->string('tgl_permohonan', 50)->nullable();
                $table->string('tgl_diperiksa', 50)->nullable();
                $table->integer('jml_dipasang')->nullable();
                $table->integer('jml_dibayar')->nullable();
                $table->string('id_reklame', 50)->nullable();
                $table->integer('sisi')->nullable();
                $table->integer('unit')->nullable();
                $table->decimal('nsl', 10, 1)->nullable();
                $table->string('jenis', 5)->nullable();
                $table->string('jenis_usaha', 50)->nullable();
            });
        }

        if (! Schema::hasTable('sptpd_reklame_detail')) {
            Schema::create('sptpd_reklame_detail', function (Blueprint $table) {
                $table->increments('id');
                $table->string('no_sptpd', 50)->nullable()->index();
                $table->string('kawasan_id', 5)->nullable();
                $table->string('kd_rek', 20)->nullable();
                $table->string('nm_rek', 200)->nullable();
                $table->string('tema', 200)->nullable();
                $table->string('kawasan', 30)->nullable();
                $table->string('lokasi', 3000)->nullable();
                $table->double('panjang')->nullable();
                $table->double('lebar')->nullable();
                $table->float('jari')->nullable();
                $table->smallInteger('sisi')->nullable();
                $table->double('luas')->nullable();
                $table->integer('unit')->nullable();
                $table->string('ketinggian', 50)->nullable();
                $table->string('lebar_jalan', 50)->nullable();
                $table->string('sudut_pandang', 25)->nullable();
                $table->integer('ketetapan')->nullable();
                $table->string('id_reklame', 50)->nullable();
                $table->date('ms_pajak1')->nullable();
                $table->date('ms_pajak2')->nullable();
            });
        }

        if (! Schema::hasTable('sptpd_hiburan')) {
            Schema::create('sptpd_hiburan', function (Blueprint $table) {
                $table->increments('id');
                $table->string('npwpd', 30)->nullable()->index();
                $table->string('no_sptpd', 30)->nullable()->index();
                $table->string('nama_perusahaan', 100)->nullable();
                $table->text('alamat')->nullable();
                $table->string('jenis_pajak', 20)->nullable();
                $table->text('ket_insidentil')->nullable();
                $table->integer('cara_hitung')->nullable();
                $table->date('tgl_diterima')->nullable();
                $table->string('jenis_hiburan', 25)->nullable();
                $table->integer('jml_biasa')->nullable();
                $table->integer('jml_libur')->nullable();
                $table->integer('rata2_biasa')->nullable();
                $table->integer('rata2_libur')->nullable();
                $table->integer('jml_meja_mesin')->nullable();
                $table->integer('jml_ruangan')->nullable();
                $table->integer('karcis_bebas')->nullable();
                $table->integer('jml_karcis')->nullable();
                $table->integer('mesin_tiket')->nullable();
                $table->integer('pembukuan')->nullable();
                $table->date('masa_pajak1')->nullable();
                $table->date('masa_pajak2')->nullable();
                $table->bigInteger('jml_bayar')->nullable();
                $table->string('author', 25)->nullable();
                $table->dateTime('created')->nullable();
                $table->dateTime('modified')->nullable();
                $table->string('petugas_input', 30)->nullable();
                $table->integer('status')->nullable()->default(0);
                $table->bigInteger('omset')->nullable();
                $table->integer('tarif')->nullable();
            });
        }

        if (! Schema::hasTable('sptpd_listrik')) {
            Schema::create('sptpd_listrik', function (Blueprint $table) {
                $table->increments('id');
                $table->string('no_sptpd', 30)->nullable()->index();
                $table->string('npwpd', 30)->nullable()->index();
                $table->string('nama_perusahaan', 100)->nullable();
                $table->text('alamat')->nullable();
                $table->integer('cara_hitung')->nullable();
                $table->date('tgl_diterima')->nullable();
                $table->string('asal_listrik', 25)->nullable();
                $table->string('gol_tarif', 25)->nullable();
                $table->string('daya_listrik', 50)->nullable();
                $table->bigInteger('tarif_kwh')->nullable();
                $table->bigInteger('pemakaian')->nullable();
                $table->bigInteger('jml_bayar')->nullable();
                $table->date('masa_pajak11')->nullable();
                $table->date('masa_pajak21')->nullable();
                $table->bigInteger('jml_bayar1')->nullable();
                $table->float('tarif_pajak1')->nullable();
                $table->bigInteger('pajak_terutang1')->nullable();
                $table->date('masa_pajak12')->nullable();
                $table->date('masa_pajak22')->nullable();
                $table->bigInteger('omset')->nullable();
                $table->float('tarif_pajak2')->nullable();
                $table->bigInteger('pajak_terutang2')->nullable();
                $table->string('author', 25)->nullable();
                $table->dateTime('created')->nullable();
                $table->dateTime('modified')->nullable();
                $table->string('petugas_input', 30)->nullable();
                $table->date('masa_pajak1')->nullable();
                $table->date('masa_pajak2')->nullable();
                $table->integer('status')->nullable()->default(0);
                $table->string('ket_insidentil', 100)->nullable();
                $table->integer('tahun_pajak')->nullable();
                $table->date('tgl_tempo')->nullable();
            });
        }

        if (! Schema::hasTable('sptpd_galianc')) {
            Schema::create('sptpd_galianc', function (Blueprint $table) {
                $table->increments('id');
                $table->string('no_sptpd', 30)->nullable()->index();
                $table->string('npwpd', 30)->nullable()->index();
                $table->string('nama_perusahaan', 100)->nullable();
                $table->text('alamat')->nullable();
                $table->integer('cara_hitung')->nullable();
                $table->date('tgl_diterima')->nullable();
                $table->text('ket_insidentil')->nullable();
                $table->integer('jenis_galian')->nullable();
                $table->date('masa_pajak1')->nullable();
                $table->date('masa_pajak2')->nullable();
                $table->string('author', 25)->nullable();
                $table->dateTime('created')->nullable();
                $table->dateTime('modified')->nullable();
                $table->string('petugas_input', 30)->nullable();
                $table->bigInteger('jml_bayar')->nullable();
                $table->integer('status')->nullable()->default(0);
                $table->bigInteger('omset')->nullable();
                $table->double('tarif')->nullable();
                $table->string('rekening', 30)->nullable();
                $table->string('id_galianc', 20)->nullable();
                $table->string('kecamatan', 50)->nullable();
                $table->integer('tahun_pajak')->nullable();
                $table->date('tgl_tempo')->nullable();
                $table->bigInteger('jumlah_minerba')->nullable();
                $table->double('tarif_minerba')->nullable();
            });
        }

        if (! Schema::hasTable('sptpd_galianc_d1')) {
            Schema::create('sptpd_galianc_d1', function (Blueprint $table) {
                $table->increments('id');
                $table->string('sptpd', 30)->index();
                $table->string('kd_rek', 20);
                $table->string('volume', 20)->nullable();
                $table->bigInteger('harga_pasar')->nullable();
                $table->bigInteger('dp')->nullable();
                $table->string('nm_rek', 150)->nullable();
                $table->string('tarif', 10)->nullable();
                $table->bigInteger('jumlah')->nullable();
                $table->string('id_galianc', 20)->nullable();
                $table->string('tarif_minerba', 10)->nullable();
                $table->bigInteger('jumlah_minerba')->nullable();
            });
        }

        if (! Schema::hasTable('sptpd_burung_walet')) {
            Schema::create('sptpd_burung_walet', function (Blueprint $table) {
                $table->increments('id');
                $table->string('npwpd', 30)->nullable()->index();
                $table->string('no_sptpd', 30)->nullable()->index();
                $table->string('nama_perusahaan', 100)->nullable();
                $table->text('alamat')->nullable();
                $table->integer('cara_hitung')->nullable();
                $table->string('golongan', 25)->nullable();
                $table->date('masa_pajak1')->nullable();
                $table->date('masa_pajak2')->nullable();
                $table->date('tgl_diterima')->nullable();
                $table->bigInteger('jml_bayar')->nullable();
                $table->string('author_session', 25)->nullable();
                $table->dateTime('created')->nullable();
                $table->dateTime('modified')->nullable();
                $table->string('petugas_input', 30)->nullable();
                $table->integer('status')->nullable()->default(0);
                $table->bigInteger('omset')->nullable();
                $table->string('ket_insidentil', 100)->nullable();
                $table->string('vol', 15)->nullable();
                $table->bigInteger('harga_jual')->nullable();
                $table->integer('tahun_pajak')->nullable();
                $table->date('tgl_tempo')->nullable();
            });
        }

        if (! Schema::hasTable('sptpd_parkir')) {
            Schema::create('sptpd_parkir', function (Blueprint $table) {
                $table->increments('id');
                $table->string('npwpd', 30)->nullable()->index();
                $table->string('no_sptpd', 30)->nullable()->index();
                $table->string('nama_perusahaan', 100)->nullable();
                $table->text('alamat')->nullable();
                $table->integer('cara_hitung')->nullable();
                $table->string('golongan', 25)->nullable();
                $table->date('masa_pajak1')->nullable();
                $table->date('masa_pajak2')->nullable();
                $table->date('tgl_diterima')->nullable();
                $table->bigInteger('jml_bayar')->nullable();
                $table->string('author_session', 25)->nullable();
                $table->dateTime('created')->nullable();
                $table->dateTime('modified')->nullable();
                $table->string('petugas_input', 30)->nullable();
                $table->integer('status')->nullable()->default(0);
                $table->bigInteger('omset')->nullable();
                $table->string('jenis_parkir', 20)->nullable();
                $table->integer('hrg_mobil')->nullable();
                $table->integer('hrg_motor')->nullable();
                $table->integer('hrg_garasi')->nullable();
                $table->integer('jum_hr_biasa')->nullable();
                $table->integer('jum_hr_minggu')->nullable();
                $table->integer('luas_area')->nullable();
                $table->integer('jum_garasi')->nullable();
            });
        }

        if (! Schema::hasTable('sptpd_air_bawah_tanah')) {
            Schema::create('sptpd_air_bawah_tanah', function (Blueprint $table) {
                $table->increments('id');
                $table->string('npwpd', 30)->nullable()->index();
                $table->string('no_sptpd', 30)->nullable()->index();
                $table->string('nama_perusahaan', 100)->nullable();
                $table->text('alamat')->nullable();
                $table->integer('cara_hitung')->nullable();
                $table->string('gol_air', 25)->nullable();
                $table->integer('lokasi_sumber_air')->nullable();
                $table->integer('tujuan_pemanfaatan_air')->nullable();
                $table->integer('kualitas_air')->nullable();
                $table->integer('tingkat_kerusakan_lingkungan')->nullable();
                $table->date('masa_pajak1')->nullable();
                $table->date('masa_pajak2')->nullable();
                $table->date('tgl_diterima')->nullable();
                $table->bigInteger('jml_bayar')->nullable();
                $table->string('author_session', 25)->nullable();
                $table->dateTime('created')->nullable();
                $table->dateTime('modified')->nullable();
                $table->string('petugas_input', 30)->nullable();
                $table->integer('harga_dasar')->nullable();
                $table->float('volume')->nullable();
                $table->integer('status')->nullable()->default(0);
                $table->bigInteger('omset')->nullable();
                $table->string('rek_air', 30)->nullable();
                $table->string('ket_insidentil', 100)->nullable();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('sptpd_air_bawah_tanah');
        Schema::dropIfExists('sptpd_parkir');
        Schema::dropIfExists('sptpd_burung_walet');
        Schema::dropIfExists('sptpd_galianc_d1');
        Schema::dropIfExists('sptpd_galianc');
        Schema::dropIfExists('sptpd_listrik');
        Schema::dropIfExists('sptpd_hiburan');
        Schema::dropIfExists('sptpd_reklame_detail');
        Schema::dropIfExists('sptpd_reklame');
        Schema::dropIfExists('sptpd_restoran');
        Schema::dropIfExists('sptpd_hotel');
        Schema::dropIfExists('sptpd_child');
        Schema::dropIfExists('sptpd');
    }
};
