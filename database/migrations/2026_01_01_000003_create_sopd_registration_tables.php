<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('register')) {
            Schema::create('register', function (Blueprint $table) {
                $table->increments('id');
                $table->string('no_daftar', 30)->nullable()->index();
                $table->string('nama_perusahaan', 100)->nullable();
                $table->text('alamat_perusahaan')->nullable();
                $table->string('jalan', 50)->nullable();
                $table->integer('rt')->nullable();
                $table->integer('rw')->nullable();
                $table->string('email', 60)->nullable();
                $table->string('kelurahan', 10)->nullable();
                $table->string('kecamatan', 30)->nullable();
                $table->string('kabupaten', 50)->nullable();
                $table->string('telp', 30)->nullable();
                $table->integer('kodepos')->nullable();
                $table->string('npwpd_pemilik', 30)->nullable();
                $table->string('nama_pemilik', 60)->nullable();
                $table->text('alamat_pemilik')->nullable();
                $table->string('jalan_pemilik', 50)->nullable();
                $table->integer('rt_pemilik')->nullable();
                $table->integer('rw_pemilik')->nullable();
                $table->string('email_pemilik', 60)->nullable();
                $table->integer('lokasi_pemilik')->nullable();
                $table->string('kelurahan_pemilik', 10)->nullable();
                $table->string('kecamatan_pemilik', 30)->nullable();
                $table->string('kabupaten_pemilik', 50)->nullable();
                $table->string('telp_pemilik', 30)->nullable();
                $table->integer('kodepos_pemilik')->nullable();
                $table->integer('jenis_usaha')->nullable();
                $table->integer('status_usaha')->nullable();
                $table->string('kategori', 30)->nullable();
                $table->integer('jml_karyawan')->nullable();
                $table->integer('ukuran_tempat')->nullable();
                $table->string('surat_izin', 50)->nullable();
                $table->string('no_surat', 50)->nullable();
                $table->date('tgl_surat')->nullable();
                $table->integer('jenis_pajak')->nullable();
                $table->bigInteger('perkiraan_omset')->nullable();
                $table->date('tgl_daftar')->nullable();
                $table->string('status_laporan', 30)->nullable()->default('PENDING');
                $table->string('author', 50)->nullable();
                $table->dateTime('created')->nullable();
                $table->dateTime('modified')->nullable();
                $table->integer('kode_kelurahan')->nullable();
                $table->integer('kode_kecamatan')->nullable();
            });
        }

        if (! Schema::hasTable('identitas_pemilik')) {
            Schema::create('identitas_pemilik', function (Blueprint $table) {
                $table->increments('id');
                $table->string('npwpd_pemilik', 30)->nullable()->index();
                $table->string('jns_identitas', 20)->nullable();
                $table->string('kewarganegaraan', 30)->nullable();
                $table->string('no_identitas', 30)->nullable();
                $table->string('nama_pemilik', 60)->nullable();
                $table->string('alamat_pemilik', 500)->nullable();
                $table->string('jalan', 50)->nullable();
                $table->integer('rt')->nullable();
                $table->integer('rw')->nullable();
                $table->string('desa_kel2', 30)->nullable();
                $table->string('kecamatan', 30)->nullable();
                $table->string('kabupaten', 50)->nullable();
                $table->string('kel_luar', 100)->nullable();
                $table->string('kec_luar', 100)->nullable();
                $table->string('kab_luar', 100)->nullable();
                $table->string('email', 60)->nullable();
                $table->string('tempat_lahir', 30)->nullable();
                $table->string('tanggal_lahir', 15)->nullable();
                $table->string('jenis_kelamin', 15)->nullable();
                $table->integer('lokasi')->nullable();
                $table->string('hp', 30)->nullable();
                $table->dateTime('created')->nullable();
                $table->dateTime('modified')->nullable();
                $table->string('author', 25)->nullable();
                $table->integer('kodepos')->nullable();
                $table->integer('status')->nullable()->default(0);
            });
        }

        if (! Schema::hasTable('identitas_perusahaan')) {
            Schema::create('identitas_perusahaan', function (Blueprint $table) {
                $table->increments('id');
                $table->string('npwpd_perusahaan', 30)->nullable()->index();
                $table->string('npwpd_lama', 30)->nullable()->index();
                $table->string('nama_perusahaan', 100)->nullable()->index();
                $table->string('alamat_perusahaan', 500)->nullable();
                $table->string('jalan', 50)->nullable();
                $table->integer('rt')->nullable();
                $table->integer('rw')->nullable();
                $table->string('email', 60)->nullable();
                $table->string('kelurahan', 10)->nullable();
                $table->string('kecamatan', 10)->nullable();
                $table->string('kabupaten', 50)->nullable();
                $table->string('telp', 30)->nullable();
                $table->integer('kodepos')->nullable();
                $table->string('npwpd_pemilik', 30)->nullable()->index();
                $table->string('nama_pemilik', 60)->nullable();
                $table->string('alamat_pemilik', 500)->nullable();
                $table->string('jalan_pemilik', 50)->nullable();
                $table->integer('rt_pemilik')->nullable();
                $table->integer('rw_pemilik')->nullable();
                $table->string('email_pemilik', 60)->nullable();
                $table->integer('lokasi_pemilik')->nullable();
                $table->integer('kelurahan_pemilik')->nullable();
                $table->string('kecamatan_pemilik', 30)->nullable();
                $table->string('kabupaten_pemilik', 50)->nullable();
                $table->string('telp_pemilik', 30)->nullable();
                $table->integer('kodepos_pemilik')->nullable();
                $table->integer('jenis_usaha')->nullable();
                $table->integer('status_usaha')->nullable();
                $table->string('kategori', 30)->nullable();
                $table->integer('jml_karyawan')->nullable();
                $table->integer('ukuran_tempat')->nullable();
                $table->string('surat_izin', 50)->nullable();
                $table->string('no_surat', 50)->nullable();
                $table->date('tgl_surat')->nullable();
                $table->integer('jenis_pajak')->nullable();
                $table->integer('gol_pajak')->nullable();
                $table->integer('jenis_pajak_detail')->nullable();
                $table->dateTime('tgl_daftar')->nullable();
                $table->string('author', 50)->nullable();
                $table->dateTime('created')->nullable();
                $table->dateTime('modified')->nullable();
                $table->date('terdaftar')->nullable();
                $table->string('kode_kelurahan', 5)->nullable();
                $table->string('kode_kecamatan', 5)->nullable();
                $table->string('status_aktip', 10)->nullable();
                $table->integer('no_urut')->nullable();
                $table->boolean('insidentil')->nullable();
                $table->boolean('jenis_wp')->nullable();
            });
        }

        if (! Schema::hasTable('pengukuhan')) {
            Schema::create('pengukuhan', function (Blueprint $table) {
                $table->increments('id');
                $table->string('npwpd', 50)->nullable()->index();
                $table->string('nama', 100)->nullable();
                $table->string('alamat', 255)->nullable();
                $table->integer('jenis_usaha')->nullable();
                $table->text('kewajiban')->nullable();
                $table->string('no_ukuh', 50)->nullable();
                $table->string('author', 50)->nullable();
                $table->dateTime('created')->nullable();
                $table->dateTime('modified')->nullable();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pengukuhan');
        Schema::dropIfExists('identitas_perusahaan');
        Schema::dropIfExists('identitas_pemilik');
        Schema::dropIfExists('register');
    }
};
