<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\FiskalReklame;
use App\Models\Hsts;
use App\Models\Skpdkb;
use App\Models\Skpdkbt;
use App\Models\Skpdlb;
use App\Models\Skpdn;
use App\Models\Skrd;
use App\Models\Sptrd;
use App\Models\Ssrd;
use App\Models\Stpd;
use App\Models\SuratPaksa;
use App\Models\SuratTegur;
use App\Models\SuratTegur2;
use App\Models\SuratTegur3;
use App\Models\SuratTegur4;
use App\Services\DataTableService;
use App\Services\PenagihanService;
use App\Services\RealisasiStsService;
use App\Services\ReportService;
use App\Services\RetribusiService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class Phase2ApiController extends Controller
{
    public function __construct(
        private readonly PenagihanService $penagihan,
        private readonly RetribusiService $retribusi,
        private readonly RealisasiStsService $stsService,
        private readonly ReportService $reports,
        private readonly DataTableService $dt
    ) {
    }

    private function fastApiPage($query, Request $request, string $table): JsonResponse
    {
        $perPage = min(100, max(1, (int) $request->get('per_page', 25)));
        $rows = $query->simplePaginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $rows->items(),
            'meta' => [
                'current_page' => $rows->currentPage(),
                'per_page' => $rows->perPage(),
                'has_more' => $rows->hasMorePages(),
                'total' => $this->dt->fastTableCount($table),
            ],
        ]);
    }

    // === STPD ===
    public function stpdIndex(Request $request): JsonResponse
    {
        return $this->fastApiPage(Stpd::with('children')->orderByDesc('id'), $request, 'stpd');
    }

    public function stpdStore(Request $request): JsonResponse
    {
        $data = $request->validate([
            'no_skpd' => ['required', 'string', 'exists:skpd,no_skpd'],
            'tanggal' => ['nullable', 'date'],
            'tanggal_tempo' => ['nullable', 'date'],
            'jumlah' => ['nullable', 'numeric', 'min:0'],
        ]);
        $stpd = $this->penagihan->createStpd(array_merge($request->all(), $data), $request->user()->username);

        return response()->json(['success' => true, 'message' => 'STPD diterbitkan.', 'data' => $stpd], 201);
    }

    public function stpdDestroy(int $id): JsonResponse
    {
        $stpd = Stpd::findOrFail($id);
        $stpd->children()->delete();
        $stpd->delete();
        return response()->json(['success' => true, 'message' => 'STPD dihapus.']);
    }

    // === Ketetapan Lanjutan ===
    public function ketetapanIndex(Request $request, string $jenis): JsonResponse
    {
        $jenis = strtolower($jenis);
        $query = match ($jenis) {
            'skpdkb' => Skpdkb::orderByDesc('id'),
            'skpdkbt' => Skpdkbt::orderByDesc('id'),
            'skpdlb' => Skpdlb::orderByDesc('id'),
            'skpdn' => Skpdn::orderByDesc('id'),
            default => abort(404),
        };
        return $this->fastApiPage($query, $request, $jenis);
    }

    public function ketetapanStore(Request $request, string $jenis): JsonResponse
    {
        $data = $request->validate([
            'npwpd' => ['required', 'string'],
            'dasar_pengenaan' => ['required', 'numeric', 'min:0'],
            'setoran' => ['nullable', 'numeric', 'min:0'],
        ]);
        $rec = $this->penagihan->createKetetapanLanjutan($jenis, array_merge($request->all(), $data), $request->user()->username);

        return response()->json(['success' => true, 'message' => strtoupper($jenis) . ' dibuat.', 'data' => $rec], 201);
    }

    // === Surat Teguran (0..3) ===
    public function teguranIndex(int $level): JsonResponse
    {
        $rows = match ($level) {
            0 => SuratTegur::orderByDesc('id_surat_tegur')->paginate(25),
            1 => SuratTegur2::orderByDesc('id_surat_tegur')->paginate(25),
            2 => SuratTegur3::orderByDesc('id_surat_tegur')->paginate(25),
            3 => SuratTegur4::orderByDesc('id_surat_tegur')->paginate(25),
            default => abort(404),
        };
        return response()->json(['success' => true, 'data' => $rows->items(), 'meta' => ['total' => $rows->total()]]);
    }

    public function teguranStore(Request $request, int $level): JsonResponse
    {
        $item = $this->penagihan->createTeguran($level, $request->all(), $request->user()->username);
        return response()->json(['success' => true, 'message' => 'Surat Teguran diterbitkan.', 'data' => $item], 201);
    }

    // === Surat Paksa & Fiskal Reklame ===
    public function paksaIndex(): JsonResponse
    {
        $rows = SuratPaksa::orderByDesc('id_surat_paksa')->paginate(25);
        return response()->json(['success' => true, 'data' => $rows->items(), 'meta' => ['total' => $rows->total()]]);
    }

    public function paksaStore(Request $request): JsonResponse
    {
        $data = $request->validate([
            'no_sk' => ['required', 'string'],
            'no_surat_tegur' => ['required', 'string'],
            'penerima' => ['required', 'string'],
            'alamat_penerima' => ['required', 'string'],
        ]);
        $sp = $this->penagihan->createSuratPaksa(array_merge($request->all(), $data), $request->user()->username);
        return response()->json(['success' => true, 'data' => $sp], 201);
    }

    public function fiskalIndex(): JsonResponse
    {
        $rows = FiskalReklame::orderByDesc('id')->paginate(25);
        return response()->json(['success' => true, 'data' => $rows->items(), 'meta' => ['total' => $rows->total()]]);
    }

    public function fiskalStore(Request $request): JsonResponse
    {
        $data = $request->validate(['no_sspd' => ['required', 'string', 'exists:sspd,no_sspd']]);
        $f = $this->penagihan->createFiskalReklame(array_merge($request->all(), $data), $request->user()->username);
        return response()->json(['success' => true, 'data' => $f], 201);
    }

    // === Retribusi ===
    public function sptrdIndex(Request $request): JsonResponse
    {
        return $this->fastApiPage(Sptrd::with('children')->orderByDesc('id'), $request, 'sptrd');
    }

    public function sptrdStore(Request $request): JsonResponse
    {
        $data = $request->validate(['npwpd' => ['required', 'string'], 'jumlah' => ['required', 'numeric', 'min:0']]);
        return response()->json(['success' => true, 'data' => $this->retribusi->createSptrd(array_merge($request->all(), $data), $request->user()->username)], 201);
    }

    public function skrdIndex(Request $request): JsonResponse
    {
        return $this->fastApiPage(Skrd::with('children')->orderByDesc('id'), $request, 'skrd');
    }

    public function skrdStore(Request $request): JsonResponse
    {
        $data = $request->validate(['jumlah' => ['required', 'numeric', 'min:0']]);
        return response()->json(['success' => true, 'data' => $this->retribusi->createSkrd(array_merge($request->all(), $data), $request->user()->username)], 201);
    }

    public function ssrdIndex(Request $request): JsonResponse
    {
        return $this->fastApiPage(Ssrd::with('details')->orderByDesc('id'), $request, 'ssrd');
    }

    public function ssrdStore(Request $request): JsonResponse
    {
        $data = $request->validate(['nomor' => ['required', 'string', 'exists:skrd,no_skrd']]);
        return response()->json(['success' => true, 'data' => $this->retribusi->recordSsrd(array_merge($request->all(), $data), $request->user()->username)], 201);
    }

    // === Realisasi STS ===
    public function stsIndex(Request $request): JsonResponse
    {
        return $this->fastApiPage(Hsts::with('details')->orderByDesc('tglsts'), $request, 'hsts');
    }

    public function stsStore(Request $request): JsonResponse
    {
        $sts = $this->stsService->createSts($request->all());
        return response()->json(['success' => true, 'data' => $sts], 201);
    }

    public function stsDestroy(Request $request): JsonResponse
    {
        $this->stsService->deleteSts((string) $request->input('nosts', ''));
        return response()->json(['success' => true, 'message' => 'STS dihapus.']);
    }

    // === Laporan ===
    public function reportShow(Request $request, string $slug): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Data laporan.',
            'data' => $this->reports->build($slug, $request->all()),
        ]);
    }
}
