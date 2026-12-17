<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('admin')) {
            Schema::create('admin', function (Blueprint $table) {
                $table->increments('id');
                $table->string('username', 50)->nullable()->index();
                $table->string('nama', 50)->nullable();
                $table->string('telp', 20)->nullable();
                $table->string('email', 100)->nullable();
                $table->string('password', 255)->nullable();
                $table->dateTime('last_login')->nullable();
                $table->string('id_modul', 10)->nullable();
                $table->string('nip', 25)->nullable();
                $table->string('bagian', 50)->nullable();
                $table->string('kd_skpd', 15)->nullable();
                $table->integer('app')->nullable()->default(1);
                $table->string('author', 30)->nullable();
                $table->dateTime('created')->nullable();
                $table->dateTime('modified')->nullable();
            });
        }

        if (! Schema::hasTable('menu_modul')) {
            Schema::create('menu_modul', function (Blueprint $table) {
                $table->increments('id_modul');
                $table->string('nm_modul', 50)->nullable();
                $table->text('menu')->nullable();
                $table->dateTime('created')->nullable();
                $table->dateTime('modified')->nullable();
                $table->string('author', 30)->nullable();
            });
        }

        if (! Schema::hasTable('menu_by_modul')) {
            Schema::create('menu_by_modul', function (Blueprint $table) {
                $table->increments('id');
                $table->string('kode', 10)->default('0')->index();
                $table->string('menu', 100)->nullable();
                $table->string('parent', 25)->nullable();
                $table->integer('posisi')->nullable();
                $table->integer('display')->nullable()->default(1);
                $table->string('controller', 80)->nullable();
                $table->integer('app')->nullable();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('menu_by_modul');
        Schema::dropIfExists('menu_modul');
        Schema::dropIfExists('admin');
    }
};
