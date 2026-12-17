<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private function addCompositeIndexIfMissing(string $table, array $columns, string $indexName): void
    {
        if (! Schema::hasTable($table)) {
            return;
        }
        foreach ($columns as $col) {
            if (! Schema::hasColumn($table, $col)) {
                return;
            }
        }

        $driver = DB::connection()->getDriverName();
        if (in_array($driver, ['mysql', 'mariadb'], true)) {
            $exists = DB::select('SHOW INDEX FROM `' . $table . '` WHERE Key_name = ?', [$indexName]);
            if (! empty($exists)) {
                return;
            }

            $parts = [];
            foreach ($columns as $col) {
                $colMeta = DB::select("SHOW COLUMNS FROM `{$table}` WHERE Field = ?", [$col]);
                $type = strtolower((string) ($colMeta[0]->Type ?? ''));
                if (str_contains($type, 'text') || (preg_match('/varchar\((\d+)\)/', $type, $m) && (int) $m[1] > 100)) {
                    $parts[] = "`{$col}`(100)";
                } else {
                    $parts[] = "`{$col}`";
                }
            }

            $expr = implode(', ', $parts);
            DB::statement("ALTER TABLE `{$table}` ADD INDEX `{$indexName}` ({$expr})");
            return;
        }

        // SQLite / others
        try {
            Schema::table($table, function (Blueprint $t) use ($columns, $indexName) {
                $t->index($columns, $indexName);
            });
        } catch (Throwable $e) {
            // Already exists
        }
    }

    public function up(): void
    {
        $composites = [
            ['skpd', ['status', 'id'], 'idx_skpd_status_id'],
            ['skpd', ['kode_sptpd', 'tgl'], 'idx_skpd_kode_tgl'],
            ['sspd', ['pembayaran', 'id'], 'idx_sspd_pembayaran_id'],
            ['sspd', ['kode_pajak', 'tanggal'], 'idx_sspd_kode_tanggal'],
            ['sptpd', ['status', 'created'], 'idx_sptpd_status_created'],
            ['nota_hitung', ['status', 'id'], 'idx_nhp_status_id'],
            ['identitas_perusahaan', ['status_aktip', 'id'], 'idx_wp_status_id'],
            ['register', ['status_laporan', 'id'], 'idx_reg_status_id'],
        ];

        foreach ($composites as [$table, $cols, $name]) {
            $this->addCompositeIndexIfMissing($table, $cols, $name);
        }
    }

    public function down(): void
    {
        // Non-destructive: retain composite performance indexes.
    }
};
