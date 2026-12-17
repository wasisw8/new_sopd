<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\IdentitasPerusahaan;
use App\Models\JenisUsaha;
use App\Models\Kecamatan;
use App\Models\Kelurahan;
use App\Models\MasterRekening;
use App\Models\MasterSptpd;
use App\Models\MasterTandaTangan;
use App\Models\Skpd;
use App\Models\Sptpd;
use App\Models\Sspd;
use App\Models\TargetPajak;
use App\Models\TarifReklame;
use App\Services\DashboardService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MasterApiController extends Controller
{
    public function dashboardSummary(DashboardService $dashboard): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Ringkasan dashboard SIMPATDA.',
            'data' => $dashboard->summary(),
        ]);
    }

    public function search(Request $request): JsonResponse
    {
        $q = trim((string) $request->get('q', ''));
        if ($q === '') {
            return response()->json(['success' => true, 'data' => []]);
        }

        $looksLikeCode = (bool) preg_match('/^[0-9A-Za-z.\-\/]+$/', $q) && strlen($q) >= 3 && preg_match('/\d/', $q);
        $codeLike = $looksLikeCode ? "{$q}%" : "%{$q}%";

        return response()->json([
            'success' => true,
            'message' => 'Hasil pencarian global.',
            'data' => [
                'perusahaan' => IdentitasPerusahaan::where('npwpd_perusahaan', 'like', $codeLike)
                    ->orWhere('nama_perusahaan', 'like', "%{$q}%")
                    ->orderByDesc('id')
                    ->limit(5)->get(['id', 'npwpd_perusahaan', 'nama_perusahaan']),
                'sptpd' => Sptpd::where('no_sptpd', 'like', $codeLike)
                    ->orWhere('npwpd', 'like', $codeLike)
                    ->orderByDesc('created')
                    ->limit(5)->get(['no_sptpd', 'npwpd', 'jumlah', 'status']),
                'skpd' => Skpd::where('no_skpd', 'like', $codeLike)
                    ->orWhere('id_billing', 'like', $codeLike)
                    ->orWhere('nama', 'like', "%{$q}%")
                    ->orderByDesc('id')
                    ->limit(5)->get(['id', 'no_skpd', 'id_billing', 'nama', 'jumlah', 'status']),
                'sspd' => Sspd::where('no_sspd', 'like', $codeLike)
                    ->orWhere('nomor', 'like', $codeLike)
                    ->orWhere('id_billing', 'like', $codeLike)
                    ->orderByDesc('id')
                    ->limit(5)->get(['id', 'no_sspd', 'nomor', 'total_setoran']),
            ],
        ]);
    }

    private function modelFor(string $resource): array
    {
        $map = [
            'kecamatan' => ['model' => Kecamatan::class, 'order' => 'kode_kecamatan', 'fields' => ['kode_kecamatan', 'nama_kecamatan']],
            'kelurahan' => ['model' => Kelurahan::class, 'order' => 'kode_kelurahan', 'fields' => ['kode_kecamatan', 'kode_kelurahan', 'nama_kelurahan']],
            'rekening' => ['model' => MasterRekening::class, 'order' => 'kd_rek', 'fields' => ['kd_rek', 'nm_rek', 'jns_pajak', 'tarif_pajak', 'status_aktif']],
            'sptpd-types' => ['model' => MasterSptpd::class, 'order' => 'id', 'fields' => ['kode_sptpd', 'nama_sptpd', 'kode_tbp', 'kode_pajak']],
            'jenis-usaha' => ['model' => JenisUsaha::class, 'order' => 'kd_jns', 'fields' => ['kd_jns', 'nm_usaha']],
            'tarif-reklame' => ['model' => TarifReklame::class, 'order' => 'id', 'fields' => ['kd_rek_reklame', 'lokasi', 'waktu', 'tarif', 'nsl']],
            'target-pajak' => ['model' => TargetPajak::class, 'order' => 'tahun', 'fields' => ['jenis_pajak', 'nama_pajak', 'tahun', 'target', 'apbd', 'jml_wp']],
            'tanda-tangan' => ['model' => MasterTandaTangan::class, 'order' => 'status_jabatan', 'fields' => ['nama_ttd', 'nip_ttd', 'jabatan_ttd', 'status_jabatan']],
        ];

        abort_unless(isset($map[$resource]), 404, 'Resource master tidak ditemukan.');

        return $map[$resource];
    }

    public function index(Request $request, string $resource): JsonResponse
    {
        $cfg = $this->modelFor($resource);
        $modelClass = $cfg['model'];
        $perPage = min(100, max(1, (int) $request->get('per_page', 25)));
        $data = $modelClass::orderBy($cfg['order'])->paginate($perPage);

        return response()->json([
            'success' => true,
            'message' => "Daftar {$resource}.",
            'data' => $data->items(),
            'meta' => [
                'current_page' => $data->currentPage(),
                'last_page' => $data->lastPage(),
                'total' => $data->total(),
            ],
        ]);
    }

    public function store(Request $request, string $resource): JsonResponse
    {
        $cfg = $this->modelFor($resource);
        $modelClass = $cfg['model'];
        $payload = $request->only($cfg['fields']);
        $item = $modelClass::create($payload);

        return response()->json([
            'success' => true,
            'message' => "Data {$resource} berhasil dibuat.",
            'data' => $item,
        ], 201);
    }

    public function show(string $resource, int $id): JsonResponse
    {
        $cfg = $this->modelFor($resource);
        $modelClass = $cfg['model'];

        return response()->json([
            'success' => true,
            'message' => "Detail {$resource}.",
            'data' => $modelClass::findOrFail($id),
        ]);
    }

    public function update(Request $request, string $resource, int $id): JsonResponse
    {
        $cfg = $this->modelFor($resource);
        $modelClass = $cfg['model'];
        $item = $modelClass::findOrFail($id);
        $item->update($request->only($cfg['fields']));

        return response()->json([
            'success' => true,
            'message' => "Data {$resource} berhasil diperbarui.",
            'data' => $item->fresh(),
        ]);
    }

    public function destroy(string $resource, int $id): JsonResponse
    {
        $cfg = $this->modelFor($resource);
        $modelClass = $cfg['model'];
        $modelClass::findOrFail($id)->delete();

        return response()->json([
            'success' => true,
            'message' => "Data {$resource} dihapus.",
        ]);
    }
}
