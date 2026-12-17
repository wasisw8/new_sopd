<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('nota_hitung')) {
            Schema::create('nota_hitung', function (Blueprint $table) {
                $table->increments('id');
                $table->string('no_nota', 30)->nullable()->index();
                $table->string('sptpd', 30)->nullable()->index();
                $table->string('npwpd', 30)->nullable()->index();
                $table->integer('cara_hitung')->nullable();
                $table->string('nama', 60)->nullable();
                $table->string('alamat', 500)->nullable();
                $table->string('nama_perusahaan', 100)->nullable();
                $table->string('alamat_perusahaan', 255)->nullable();
                $table->string('masa_pajak1', 3)->nullable();
                $table->string('masa_pajak2', 3)->nullable();
                $table->integer('tahun')->nullable();
                $table->date('tgl')->nullable();
                $table->integer('sk')->nullable();
                $table->string('kep_proyek', 1000)->nullable();
                $table->string('jumlah', 30)->nullable();
                $table->string('nama_sptpd', 5)->nullable()->index();
                $table->string('author', 25)->nullable();
                $table->dateTime('created')->nullable();
                $table->dateTime('modified')->nullable();
                $table->integer('status')->nullable()->default(0);
                $table->string('ket_nhp', 2000)->nullable();
                $table->date('tgl_tempo')->nullable();
                $table->date('tgl_terbit')->nullable();
                $table->date('masa_pajak_1')->nullable();
                $table->date('masa_pajak_2')->nullable();
            });
        }

        if (! Schema::hasTable('nhp_child')) {
            Schema::create('nhp_child', function (Blueprint $table) {
                $table->increments('id');
                $table->string('no_nota', 30)->nullable()->index();
                $table->string('kd_rek', 30)->nullable();
                $table->string('nm_rek', 150)->nullable();
                $table->double('dp')->nullable();
                $table->float('tarif')->nullable();
                $table->double('kenaikan')->nullable();
                $table->double('denda')->nullable();
                $table->double('kompensasi')->nullable();
                $table->double('bunga')->nullable();
                $table->double('jumlah')->nullable();
                $table->text('ket')->nullable();
                $table->string('sptpd', 30)->nullable();
            });
        }

        if (! Schema::hasTable('skpd')) {
            Schema::create('skpd', function (Blueprint $table) {
                $table->increments('id');
                $table->string('no_skpd', 30)->nullable()->index();
                $table->string('nota_hitung', 30)->nullable()->index();
                $table->string('npwpd', 30)->nullable()->index();
                $table->string('nama', 100)->nullable();
                $table->text('alamat')->nullable();
                $table->string('nm_pemilik', 60)->nullable();
                $table->text('alamat_pemilik')->nullable();
                $table->string('masa_pajak1', 2)->nullable();
                $table->string('masa_pajak2', 2)->nullable();
                $table->string('tahun', 4)->nullable();
                $table->date('tgl_jth_tempo')->nullable();
                $table->date('tgl')->nullable();
                $table->string('no_sptpd', 30)->nullable();
                $table->string('no_kohir', 15)->nullable();
                $table->string('jumlah', 30)->nullable();
                $table->string('kode_sptpd', 5)->nullable();
                $table->dateTime('created')->nullable();
                $table->string('author', 25)->nullable();
                $table->dateTime('modified')->nullable();
                $table->integer('status')->nullable()->default(0);
                $table->integer('tahun_transaksi')->nullable();
                $table->string('id_ttd', 5)->nullable();
                $table->string('ket_skpd', 5000)->nullable();
                $table->date('masa_pajak_1')->nullable();
                $table->date('masa_pajak_2')->nullable();
                $table->decimal('id_billing', 20, 0)->nullable()->index();
            });
        }

        if (! Schema::hasTable('skpd_child')) {
            Schema::create('skpd_child', function (Blueprint $table) {
                $table->increments('id');
                $table->string('skpd', 30)->nullable()->index();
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

        if (! Schema::hasTable('sspd')) {
            Schema::create('sspd', function (Blueprint $table) {
                $table->increments('id');
                $table->string('no_sspd', 30)->nullable()->index();
                $table->integer('dasar_setoran')->nullable();
                $table->string('pembayaran', 5)->nullable();
                $table->date('tanggal')->nullable();
                $table->string('nomor', 30)->nullable()->index();
                $table->string('npwpd', 50)->nullable()->index();
                $table->string('nama_perusahaan', 100)->nullable();
                $table->text('alamat_perusahaan')->nullable();
                $table->string('nama_pemilik', 60)->nullable();
                $table->text('alamat_pemilik')->nullable();
                $table->string('masa_pajak1', 30)->nullable();
                $table->string('masa_pajak2', 30)->nullable();
                $table->integer('tahun_pajak')->nullable();
                $table->text('keterangan')->nullable();
                $table->bigInteger('ketetapan')->nullable()->default(0);
                $table->bigInteger('total_setoran')->nullable();
                $table->bigInteger('setoran')->nullable()->default(0);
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
                $table->integer('ttd_sspd')->nullable();
                $table->date('masa_pajak_1')->nullable();
                $table->date('masa_pajak_2')->nullable();
                $table->decimal('id_billing', 20, 0)->nullable()->index();
                $table->bigInteger('setoran_minerba')->nullable();
            });
        }

        if (! Schema::hasTable('sspd_detail')) {
            Schema::create('sspd_detail', function (Blueprint $table) {
                $table->increments('id');
                $table->string('no_sspd', 30)->nullable()->index();
                $table->string('kode_rekening', 30)->nullable();
                $table->text('nama_rekening')->nullable();
                $table->double('dp')->nullable();
                $table->double('tarif')->nullable();
                $table->double('tarif_minerba')->nullable();
                $table->double('kenaikan')->nullable();
                $table->double('denda')->nullable();
                $table->double('kompensasi')->nullable();
                $table->double('bunga')->nullable();
                $table->double('jumlah')->nullable();
                $table->double('jumlah_minerba')->nullable();
            });
        }

        if (! Schema::hasTable('pembayaran')) {
            Schema::create('pembayaran', function (Blueprint $table) {
                $table->increments('id');
                $table->string('no_sspd', 50)->nullable()->index();
                $table->string('no_skpd', 50)->nullable();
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

        if (! Schema::hasTable('postheader')) {
            Schema::create('postheader', function (Blueprint $table) {
                $table->increments('id');
                $table->string('TransNo', 60)->unique();
                $table->string('npwpd', 30)->nullable()->index();
                $table->string('nama_restoran', 150)->nullable();
                $table->dateTime('date')->nullable();
                $table->bigInteger('Total')->default(0);
            });
        }

        if (! Schema::hasTable('postdetail')) {
            Schema::create('postdetail', function (Blueprint $table) {
                $table->increments('id');
                $table->string('TransNo', 60)->index();
                $table->string('MenuName', 150)->nullable();
                $table->integer('Quantity')->default(1);
                $table->bigInteger('Price')->default(0);
                $table->bigInteger('Jumlah')->default(0);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('postdetail');
        Schema::dropIfExists('postheader');
        Schema::dropIfExists('pembayaran');
        Schema::dropIfExists('sspd_detail');
        Schema::dropIfExists('sspd');
        Schema::dropIfExists('skpd_child');
        Schema::dropIfExists('skpd');
        Schema::dropIfExists('nhp_child');
        Schema::dropIfExists('nota_hitung');
    }
};
