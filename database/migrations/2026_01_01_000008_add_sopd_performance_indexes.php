<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private function addIndexIfMissing(string $table, string $column, string $indexName): void
    {
        if (! Schema::hasTable($table) || ! Schema::hasColumn($table, $column)) {
            return;
        }

        $driver = DB::connection()->getDriverName();
        if (in_array($driver, ['mysql', 'mariadb'], true)) {
            $exists = DB::select('SHOW INDEX FROM `' . $table . '` WHERE Key_name = ?', [$indexName]);
            if (! empty($exists)) {
                return;
            }
            // Check if column is already the leading column of any index
            $leading = DB::select('SHOW INDEX FROM `' . $table . '` WHERE Column_name = ? AND Seq_in_index = 1', [$column]);
            if (! empty($leading)) {
                return;
            }
            // Check column type: apply prefix length (191) for TEXT or VARCHAR > 191 on MariaDB/MySQL
            $colMeta = DB::select("SHOW COLUMNS FROM `{$table}` WHERE Field = ?", [$column]);
            $type = strtolower((string) ($colMeta[0]->Type ?? ''));
            $colExpr = "`{$column}`";
            if (str_contains($type, 'text') || (preg_match('/varchar\((\d+)\)/', $type, $m) && (int) $m[1] > 191)) {
                $colExpr = "`{$column}`(191)";
            }
            DB::statement("ALTER TABLE `{$table}` ADD INDEX `{$indexName}` ({$colExpr})");
            return;
        }

        // SQLite / others
        try {
            Schema::table($table, function (Blueprint $t) use ($column, $indexName) {
                $t->index($column, $indexName);
            });
        } catch (Throwable $e) {
            // Already exists
        }
    }

    public function up(): void
    {
        $indexes = [
            ['skpd', 'status', 'idx_skpd_status'],
            ['skpd', 'no_skpd', 'idx_skpd_no_skpd'],
            ['skpd', 'npwpd', 'idx_skpd_npwpd'],
            ['skpd', 'id_billing', 'idx_skpd_id_billing'],
            ['skpd', 'tgl', 'idx_skpd_tgl'],
            ['sspd', 'tanggal', 'idx_sspd_tanggal'],
            ['sspd', 'kode_pajak', 'idx_sspd_kode_pajak'],
            ['sspd', 'pembayaran', 'idx_sspd_pembayaran'],
            ['sspd', 'id_billing', 'idx_sspd_id_billing'],
            ['sptpd', 'status', 'idx_sptpd_status'],
            ['sptpd', 'tanggal', 'idx_sptpd_tanggal'],
            ['sptpd', 'created', 'idx_sptpd_created'],
            ['nota_hitung', 'status', 'idx_nhp_status'],
            ['identitas_pemilik', 'npwpd_pemilik', 'idx_pemilik_npwpd'],
            ['identitas_pemilik', 'nama_pemilik', 'idx_pemilik_nama'],
        ];

        foreach ($indexes as [$table, $col, $name]) {
            $this->addIndexIfMissing($table, $col, $name);
        }
    }

    public function down(): void
    {
        // Non-destructive: keep performance indexes.
    }
};
