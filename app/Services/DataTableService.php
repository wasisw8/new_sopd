<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class DataTableService
{
    /**
     * High-performance server-side DataTable executor optimized for million-row tables.
     *
     * Avoids expensive COUNT(*) and deep OFFSET scans via:
     * 1) O(1) INFORMATION_SCHEMA.TABLES.TABLE_ROWS estimate for recordsTotal on MySQL/MariaDB.
     * 2) Optional Keyset / Seek Cursor pagination (WHERE pk < cursor) for O(log N) deep paging.
     * 3) N+1 peek (limit($perPage + 1)) to determine hasMore without COUNT(*) on filtered queries.
     * 4) Strict column projection (SELECT) and whitelisted ORDER BY columns.
     */
    public function execute(EloquentBuilder|QueryBuilder $query, Request $request, array $config): array
    {
        $t0 = microtime(true);

        $draw = max(1, (int) $request->input('draw', 1));
        $page = max(1, (int) $request->input('page', 1));
        $perPage = min(100, max(10, (int) $request->input('per_page', $config['perPage'] ?? 15)));
        $search = trim((string) $request->input('q', ''));
        $searchMode = strtolower((string) $request->input('search_mode', 'smart'));
        $cursor = $request->input('cursor');

        $table = $config['table'];
        $select = $config['select'] ?? ['*'];
        $searchable = $config['searchable'] ?? [];
        $prefixCols = $config['prefixSearch'] ?? [];
        $sortable = $config['sortable'] ?? [];
        $defaultSort = $config['defaultSort'] ?? ['id', 'desc'];

        // Apply strict column projection
        $query->select($select);

        // Apply search
        $isFiltered = $search !== '' || ! empty($config['isFiltered']);
        if ($search !== '' && ! empty($searchable)) {
            $usePrefixOnly = $searchMode === 'prefix';
            $looksLikeCode = (bool) preg_match('/^[0-9A-Za-z.\-\/]+$/', $search) && strlen($search) >= 4 && preg_match('/\d/', $search);

            $query->where(function ($w) use ($searchable, $prefixCols, $search, $usePrefixOnly, $looksLikeCode) {
                foreach ($searchable as $col) {
                    $isPrefixCol = in_array($col, $prefixCols, true);
                    if ($usePrefixOnly || ($isPrefixCol && $looksLikeCode)) {
                        $w->orWhere($col, 'like', $search . '%');
                    } else {
                        $w->orWhere($col, 'like', '%' . $search . '%');
                    }
                }
            });
        }

        // Apply whitelisted sort
        $reqSort = (string) $request->input('sort', '');
        $reqDir = strtolower((string) $request->input('dir', 'desc')) === 'asc' ? 'asc' : 'desc';
        if ($reqSort !== '' && isset($sortable[$reqSort])) {
            $activeSortCol = $sortable[$reqSort];
            $activeSortDir = $reqDir;
        } else {
            $activeSortCol = $defaultSort[0];
            $activeSortDir = strtolower((string) ($defaultSort[1] ?? 'desc')) === 'asc' ? 'asc' : 'desc';
        }
        $query->orderBy($activeSortCol, $activeSortDir);

        // Detect if keyset seek pagination can be applied (monotonic numeric PK column)
        $bareSortCol = str_contains($activeSortCol, '.') ? substr($activeSortCol, strrpos($activeSortCol, '.') + 1) : $activeSortCol;
        $supportsKeyset = in_array($bareSortCol, ['id', 'id_surat_tegur', 'id_surat_paksa', 'id_usaha'], true);

        $usedKeyset = false;
        $offset = ($page - 1) * $perPage;
        if ($supportsKeyset && $cursor !== null && $cursor !== '' && is_numeric($cursor)) {
            $op = $activeSortDir === 'desc' ? '<' : '>';
            $query->where($activeSortCol, $op, (int) $cursor);
            $rows = $query->limit($perPage + 1)->get();
            $usedKeyset = true;
        } else {
            // Fast N+1 peek pagination (zero COUNT(*) overhead on million-row filtered queries)
            $rows = $query->offset($offset)->limit($perPage + 1)->get();
        }

        $hasMore = $rows->count() > $perPage;
        if ($hasMore) {
            $rows = $rows->slice(0, $perPage)->values();
        }

        // Compute nextCursor for O(log N) keyset paging on next page click
        $nextCursor = null;
        if ($supportsKeyset && $hasMore && $rows->isNotEmpty()) {
            $last = $rows->last();
            $val = is_array($last) ? ($last[$bareSortCol] ?? null) : ($last->{$bareSortCol} ?? null);
            if ($val !== null && is_numeric($val)) {
                $nextCursor = (int) $val;
            }
        }

        // Fast O(1) total estimate
        $recordsTotal = $this->fastTableCount($table);
        $recordsFiltered = $isFiltered ? null : $recordsTotal;

        // Optional transformer
        if (isset($config['transform']) && is_callable($config['transform'])) {
            $data = $rows->map($config['transform'])->values()->all();
        } else {
            $data = $rows->values()->all();
        }

        $elapsedMs = (int) round((microtime(true) - $t0) * 1000);

        return [
            'draw' => $draw,
            'page' => $page,
            'perPage' => $perPage,
            'from' => count($data) > 0 ? $offset + 1 : 0,
            'to' => $offset + count($data),
            'hasMore' => $hasMore,
            'nextCursor' => $nextCursor,
            'paginationMode' => $usedKeyset ? 'keyset' : 'offset',
            'isFiltered' => $isFiltered,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'elapsedMs' => $elapsedMs,
            'data' => $data,
        ];
    }

    public function fastTableCount(string $table): int
    {
        $driver = DB::connection()->getDriverName();
        $cacheKey = "dt_fast_count_{$driver}_{$table}";

        return (int) Cache::remember($cacheKey, 60, function () use ($driver, $table) {
            if (in_array($driver, ['mysql', 'mariadb'], true)) {
                $dbName = DB::connection()->getDatabaseName();
                $row = DB::selectOne(
                    'SELECT TABLE_ROWS as est FROM information_schema.TABLES WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ?',
                    [$dbName, $table]
                );
                $est = (int) ($row->est ?? 0);
                // For small master tables (< 10k), get exact count; for large/million-row tables use instant O(1) estimate
                if ($est < 10000) {
                    return (int) DB::table($table)->count();
                }
                return $est;
            }

            return (int) DB::table($table)->count();
        });
    }
}
