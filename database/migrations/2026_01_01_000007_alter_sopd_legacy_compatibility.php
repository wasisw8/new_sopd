<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $driver = DB::connection()->getDriverName();
        if (in_array($driver, ['mysql', 'mariadb'], true) && Schema::hasTable('admin')) {
            DB::statement('ALTER TABLE `admin` MODIFY `password` VARCHAR(255) NULL');
        }
    }

    public function down(): void
    {
        // Non-destructive: do not shrink admin.password to prevent truncating bcrypt hashes.
    }
};
