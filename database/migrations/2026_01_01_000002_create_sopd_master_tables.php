<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('kecamatan')) {
            Schema::create('kecamatan', function (Blueprint $table) {
                $table->increments('id');
                $table->string('kode_kecamatan', 5)->index();
                $table->string('nama_kecamatan', 50);
            });
        }

        if (! Schema::hasTable('kelurahan')) {
            Schema::create('kelurahan', function (Blueprint $table) {
                $table->increments('id');
                $table->string('kode_kelurahan', 5)->nullable()->index();
                $table->string('nama_kelurahan', 50)->nullable();
                $table->string('kode_kecamatan', 5)->nullable()->index();
            });
        }

        if (! Schema::hasTable('master_rekening')) {
            Schema::create('master_rekening', function (Blueprint $table) {
                $table->increments('id');
                $table->string('kd_rek', 20)->index();
                $table->string('nm_rek', 450)->nullable();
                $table->string('jns_pajak', 5)->nullable();
                $table->integer('tarif_pajak')->nullable();
                $table->integer('status_aktif')->nullable()->default(1);
                $table->integer('status_child')->nullable();
                $table->dateTime('created')->nullable();
                $table->string('author', 15)->nullable();
                $table->string('pajak', 2)->nullable();
                $table->string('pajak_det', 3)->nullable();
                $table->integer('tarif_minerba')->nullable();
            });
        }

        if (! Schema::hasTable('master_sptpd')) {
            Schema::create('master_sptpd', function (Blueprint $table) {
                $table->increments('id');
                $table->string('kode_sptpd', 15)->nullable()->index();
                $table->string('nama_sptpd', 150)->nullable()->index();
                $table->string('kode_tbp', 30)->nullable();
                $table->string('max', 10)->nullable();
                $table->string('kode_pajak', 10)->nullable();
            });
        }

        if (! Schema::hasTable('jenis_usaha')) {
            Schema::create('jenis_usaha', function (Blueprint $table) {
                $table->increments('id_usaha');
                $table->string('kd_jns', 5)->nullable();
                $table->string('nm_usaha', 50)->nullable();
            });
        }

        if (! Schema::hasTable('jenis')) {
            Schema::create('jenis', function (Blueprint $table) {
                $table->increments('id');
                $table->string('kode_jenis', 5)->index();
                $table->string('nama_jenis', 50);
                $table->integer('tarif_pajak')->nullable();
            });
        }

        if (! Schema::hasTable('master_tanda_tangan')) {
            Schema::create('master_tanda_tangan', function (Blueprint $table) {
                $table->increments('id');
                $table->string('nama_ttd', 50)->nullable();
                $table->string('nip_ttd', 30)->nullable();
                $table->string('jabatan_ttd', 100)->nullable();
                $table->integer('status_jabatan')->nullable();
            });
        }

        if (! Schema::hasTable('tarif_reklame')) {
            Schema::create('tarif_reklame', function (Blueprint $table) {
                $table->increments('id');
                $table->string('kd_rek_reklame', 50)->nullable();
                $table->string('lokasi', 30)->nullable();
                $table->string('waktu', 30)->nullable();
                $table->integer('tarif')->nullable();
                $table->decimal('nsl', 30, 1)->nullable();
            });
        }

        if (! Schema::hasTable('target_pajak')) {
            Schema::create('target_pajak', function (Blueprint $table) {
                $table->increments('id');
                $table->string('jenis_pajak', 10)->nullable();
                $table->double('target')->nullable();
                $table->string('nama_pajak', 50)->nullable();
                $table->double('apbd')->nullable();
                $table->integer('tahun')->nullable();
                $table->double('jml_wp')->nullable();
                $table->date('tgl_input')->nullable();
            });
        }

        if (! Schema::hasTable('target_rincian')) {
            Schema::create('target_rincian', function (Blueprint $table) {
                $table->increments('id');
                $table->string('kode_rekening', 20)->nullable();
                $table->decimal('target_pajak', 15, 0)->nullable();
                $table->integer('tahun')->nullable();
            });
        }

        if (! Schema::hasTable('status')) {
            Schema::create('status', function (Blueprint $table) {
                $table->increments('id_status');
                $table->string('nm_status', 50)->nullable();
            });
        }

        if (! Schema::hasTable('no_max')) {
            Schema::create('no_max', function (Blueprint $table) {
                $table->integer('id')->default(0)->primary();
                $table->string('max_sptpd', 15)->nullable();
                $table->string('max_nhp', 15)->nullable();
                $table->string('max_skpd', 15)->nullable();
                $table->string('max_sspd', 15)->nullable();
                $table->string('max_sptrd', 15)->nullable();
                $table->string('max_skrd', 15)->nullable();
            });
        }

        if (! Schema::hasTable('no_max_npwpd')) {
            Schema::create('no_max_npwpd', function (Blueprint $table) {
                $table->increments('id');
                $table->string('kd_jns', 15)->nullable();
                $table->string('nama_jns', 150)->nullable();
                $table->string('max', 10)->nullable();
            });
        }

        if (! Schema::hasTable('no_max_transaksi')) {
            Schema::create('no_max_transaksi', function (Blueprint $table) {
                $table->increments('kode_pajak');
                $table->string('no_max', 20)->nullable();
                $table->string('kode_rekening', 50)->nullable();
                $table->string('nama_pajak', 100)->nullable();
                $table->string('jenis_pajak', 10)->nullable();
                $table->string('jns_transaksi', 20)->nullable();
                $table->integer('tahun_pajak')->nullable();
                $table->string('no_transaksi', 50)->nullable();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('no_max_transaksi');
        Schema::dropIfExists('no_max_npwpd');
        Schema::dropIfExists('no_max');
        Schema::dropIfExists('status');
        Schema::dropIfExists('target_rincian');
        Schema::dropIfExists('target_pajak');
        Schema::dropIfExists('tarif_reklame');
        Schema::dropIfExists('master_tanda_tangan');
        Schema::dropIfExists('jenis');
        Schema::dropIfExists('jenis_usaha');
        Schema::dropIfExists('master_sptpd');
        Schema::dropIfExists('master_rekening');
        Schema::dropIfExists('kelurahan');
        Schema::dropIfExists('kecamatan');
    }
};
