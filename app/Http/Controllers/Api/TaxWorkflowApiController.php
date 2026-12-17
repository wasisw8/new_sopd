<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\IdentitasPemilik;
use App\Models\IdentitasPerusahaan;
use App\Models\NotaHitung;
use App\Models\Pengukuhan;
use App\Models\Register;
use App\Models\Skpd;
use App\Models\Sspd;
use App\Services\AssessmentService;
use App\Services\DataTableService;
use App\Services\PaymentService;
use App\Services\SopdCache;
use App\Services\SopdNumberingService;
use App\Services\SptpdRegistry;
use App\Services\SptpdService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TaxWorkflowApiController extends Controller
{
    public function __construct(
        private readonly SopdNumberingService $numbering,
        private readonly SptpdService $sptpdService,
        private readonly AssessmentService $assessment,
        private readonly PaymentService $paymentService,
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

    // === Register & Wajib Pajak ===
    public function registerIndex(Request $request): JsonResponse
    {
        return $this->fastApiPage(Register::orderByDesc('id'), $request, 'register');
    }

    public function registerStore(Request $request): JsonResponse
    {
        $data = $request->validate([
            'nama_perusahaan' => ['required', 'string', 'max:100'],
            'alamat_perusahaan' => ['required', 'string'],
            'kecamatan' => ['required', 'string'],
            'kelurahan' => ['required', 'string'],
            'nama_pemilik' => ['required', 'string', 'max:60'],
            'alamat_pemilik' => ['required', 'string'],
            'jenis_pajak' => ['required', 'integer'],
            'perkiraan_omset' => ['nullable', 'numeric'],
        ]);

        $reg = Register::create(array_merge($data, [
            'no_daftar' => $this->numbering->generateNoDaftar(),
            'kabupaten' => 'Sanggau',
            'tgl_daftar' => now()->toDateString(),
            'status_laporan' => 'PENDING',
            'author' => $request->user()->username,
        ]));

        return response()->json(['success' => true, 'message' => 'Register tersimpan.', 'data' => $reg], 201);
    }

    public function registerApprove(Request $request, int $id): JsonResponse
    {
        $reg = Register::findOrFail($id);
        if ($reg->status_laporan === 'APPROVED') {
            return response()->json(['success' => false, 'message' => 'Register sudah disetujui.'], 409);
        }

        $perusahaan = DB::transaction(function () use ($reg, $request) {
            $npwpdPemilik = $reg->npwpd_pemilik ?: $this->numbering->generateNpwpdPemilik($reg->kecamatan, $reg->kelurahan);
            $pemilik = IdentitasPemilik::firstOrCreate(
                ['npwpd_pemilik' => $npwpdPemilik],
                [
                    'jns_identitas' => 'KTP',
                    'kewarganegaraan' => 'WNI',
                    'nama_pemilik' => $reg->nama_pemilik,
                    'alamat_pemilik' => $reg->alamat_pemilik,
                    'kecamatan' => $reg->kecamatan,
                    'desa_kel2' => $reg->kelurahan,
                    'kabupaten' => 'Sanggau',
                    'author' => $request->user()->username,
                    'status' => 1,
                ]
            );

            $npwpd = $this->numbering->generateNpwpdPerusahaan((string) ($reg->jenis_pajak ?? '1'), $reg->kecamatan, $reg->kelurahan);
            $wp = IdentitasPerusahaan::create([
                'npwpd_perusahaan' => $npwpd,
                'nama_perusahaan' => $reg->nama_perusahaan,
                'alamat_perusahaan' => $reg->alamat_perusahaan,
                'kecamatan' => $reg->kecamatan,
                'kelurahan' => $reg->kelurahan,
                'kode_kecamatan' => $reg->kecamatan,
                'kode_kelurahan' => $reg->kelurahan,
                'kabupaten' => 'Sanggau',
                'npwpd_pemilik' => $pemilik->npwpd_pemilik,
                'nama_pemilik' => $pemilik->nama_pemilik,
                'jenis_pajak' => $reg->jenis_pajak,
                'tgl_daftar' => now(),
                'terdaftar' => now()->toDateString(),
                'status_aktip' => 'AKTIF',
                'author' => $request->user()->username,
            ]);

            $reg->update(['npwpd_pemilik' => $pemilik->npwpd_pemilik, 'status_laporan' => 'APPROVED']);

            return $wp;
        });

        return response()->json(['success' => true, 'message' => 'Register disetujui.', 'data' => $perusahaan]);
    }

    public function pemilikIndex(Request $request): JsonResponse
    {
        return $this->fastApiPage(IdentitasPemilik::orderByDesc('id'), $request, 'identitas_pemilik');
    }

    public function pemilikStore(Request $request): JsonResponse
    {
        $data = $request->validate([
            'jns_identitas' => ['required', 'string'],
            'no_identitas' => ['required', 'string'],
            'nama_pemilik' => ['required', 'string'],
            'alamat_pemilik' => ['required', 'string'],
            'kecamatan' => ['required', 'string'],
            'desa_kel2' => ['required', 'string'],
        ]);
        $item = IdentitasPemilik::create(array_merge($data, [
            'npwpd_pemilik' => $this->numbering->generateNpwpdPemilik($data['kecamatan'], $data['desa_kel2']),
            'kewarganegaraan' => 'WNI',
            'kabupaten' => 'Sanggau',
            'status' => 1,
            'author' => $request->user()->username,
        ]));

        return response()->json(['success' => true, 'data' => $item], 201);
    }

    public function perusahaanIndex(Request $request): JsonResponse
    {
        $q = trim((string) $request->get('q', ''));
        $query = IdentitasPerusahaan::orderByDesc('id');
        if ($q !== '') {
            $looksCode = (bool) preg_match('/^[0-9A-Za-z.\-]+$/', $q) && preg_match('/\d/', $q);
            $query->where('npwpd_perusahaan', 'like', $looksCode ? "{$q}%" : "%{$q}%")
                ->orWhere('nama_perusahaan', 'like', "%{$q}%");
        }

        return $this->fastApiPage($query, $request, 'identitas_perusahaan');
    }

    public function perusahaanStore(Request $request): JsonResponse
    {
        $data = $request->validate([
            'nama_perusahaan' => ['required', 'string'],
            'alamat_perusahaan' => ['required', 'string'],
            'npwpd_pemilik' => ['required', 'string'],
            'kecamatan' => ['required', 'string'],
            'kelurahan' => ['required', 'string'],
            'jenis_pajak' => ['required', 'integer'],
        ]);
        $pemilik = IdentitasPemilik::where('npwpd_pemilik', $data['npwpd_pemilik'])->first();
        $wp = IdentitasPerusahaan::create([
            'npwpd_perusahaan' => $this->numbering->generateNpwpdPerusahaan((string) $data['jenis_pajak'], $data['kecamatan'], $data['kelurahan']),
            'nama_perusahaan' => $data['nama_perusahaan'],
            'alamat_perusahaan' => $data['alamat_perusahaan'],
            'kecamatan' => $data['kecamatan'],
            'kelurahan' => $data['kelurahan'],
            'kode_kecamatan' => $data['kecamatan'],
            'kode_kelurahan' => $data['kelurahan'],
            'kabupaten' => 'Sanggau',
            'npwpd_pemilik' => $data['npwpd_pemilik'],
            'nama_pemilik' => $pemilik?->nama_pemilik,
            'jenis_pajak' => $data['jenis_pajak'],
            'tgl_daftar' => now(),
            'terdaftar' => now()->toDateString(),
            'status_aktip' => 'AKTIF',
            'author' => $request->user()->username,
        ]);

        return response()->json(['success' => true, 'data' => $wp], 201);
    }

    public function pengukuhanIndex(Request $request): JsonResponse
    {
        return $this->fastApiPage(Pengukuhan::orderByDesc('id'), $request, 'pengukuhan');
    }

    public function pengukuhanStore(Request $request): JsonResponse
    {
        $data = $request->validate(['npwpd' => ['required', 'string'], 'kewajiban' => ['required', 'string']]);
        $wp = IdentitasPerusahaan::where('npwpd_perusahaan', $data['npwpd'])->firstOrFail();
        $ukuh = Pengukuhan::create([
            'npwpd' => $wp->npwpd_perusahaan,
            'nama' => $wp->nama_perusahaan,
            'alamat' => $wp->alamat_perusahaan,
            'jenis_usaha' => $wp->jenis_usaha,
            'kewajiban' => $data['kewajiban'],
            'no_ukuh' => $this->numbering->generateNoUkuh(),
            'author' => $request->user()->username,
        ]);

        return response()->json(['success' => true, 'data' => $ukuh], 201);
    }

    // === SPTPD (9 Jenis Pajak) ===
    public function sptpdAll(Request $request): JsonResponse
    {
        $rows = $this->sptpdService->listAll($request->get('kode'), $request->get('q'), 25);
        return response()->json(['success' => true, 'data' => $rows->items(), 'meta' => ['total' => $rows->total()]]);
    }

    public function sptpdIndex(Request $request, string $kode): JsonResponse
    {
        abort_unless(SptpdRegistry::exists($kode), 404);
        $rows = $this->sptpdService->listByKode($kode, $request->get('q'), 25);
        return response()->json(['success' => true, 'data' => $rows->items(), 'meta' => ['total' => $rows->total()]]);
    }

    public function sptpdStore(Request $request, string $kode): JsonResponse
    {
        abort_unless(SptpdRegistry::exists($kode), 404);
        $data = $request->validate([
            'npwpd' => ['required', 'string'],
            'nama_perusahaan' => ['required', 'string'],
            'alamat' => ['nullable', 'string'],
            'kd_rek' => ['nullable', 'string'],
            'tgl_diterima' => ['required', 'date'],
            'masa_pajak1' => ['required', 'date'],
            'masa_pajak2' => ['required', 'date'],
            'omset' => ['nullable', 'numeric', 'min:0'],
            'tarif' => ['nullable', 'numeric', 'min:0'],
            'jml_bayar' => ['nullable', 'numeric', 'min:0'],
        ]);
        $record = $this->sptpdService->create($kode, array_merge($request->all(), $data), $request->user()->username);

        return response()->json(['success' => true, 'message' => 'SPTPD dibuat.', 'data' => $record], 201);
    }

    public function sptpdShow(string $kode, int $id): JsonResponse
    {
        abort_unless(SptpdRegistry::exists($kode), 404);
        return response()->json(['success' => true, 'data' => $this->sptpdService->findById($kode, $id)]);
    }

    public function sptpdUpdate(Request $request, string $kode, int $id): JsonResponse
    {
        abort_unless(SptpdRegistry::exists($kode), 404);
        $data = $request->validate([
            'npwpd' => ['required', 'string'],
            'nama_perusahaan' => ['required', 'string'],
            'tgl_diterima' => ['required', 'date'],
            'masa_pajak1' => ['required', 'date'],
            'masa_pajak2' => ['required', 'date'],
            'omset' => ['nullable', 'numeric', 'min:0'],
            'tarif' => ['nullable', 'numeric', 'min:0'],
            'jml_bayar' => ['nullable', 'numeric', 'min:0'],
        ]);
        $record = $this->sptpdService->update($kode, $id, array_merge($request->all(), $data), $request->user()->username);

        return response()->json(['success' => true, 'message' => 'SPTPD diperbarui.', 'data' => $record]);
    }

    public function sptpdDestroy(string $kode, int $id): JsonResponse
    {
        abort_unless(SptpdRegistry::exists($kode), 404);
        $this->sptpdService->delete($kode, $id);
        return response()->json(['success' => true, 'message' => 'SPTPD dihapus.']);
    }

    // === Nota Hitung & SKPD ===
    public function notaIndex(Request $request): JsonResponse
    {
        return $this->fastApiPage(NotaHitung::with('children')->orderByDesc('id'), $request, 'nota_hitung');
    }

    public function notaStore(Request $request): JsonResponse
    {
        $data = $request->validate([
            'sptpd' => ['required', 'string', 'exists:sptpd,no_sptpd'],
            'tgl' => ['nullable', 'date'],
            'tgl_tempo' => ['nullable', 'date'],
            'dp' => ['nullable', 'numeric', 'min:0'],
            'tarif' => ['nullable', 'numeric', 'min:0'],
            'denda' => ['nullable', 'numeric', 'min:0'],
        ]);
        $nota = $this->assessment->createNotaHitung(array_merge($request->all(), $data), $request->user()->username);

        return response()->json(['success' => true, 'message' => 'Nota Hitung dibuat.', 'data' => $nota], 201);
    }

    public function notaDestroy(int $id): JsonResponse
    {
        $this->assessment->deleteNotaHitung($id);
        return response()->json(['success' => true, 'message' => 'Nota Hitung dihapus.']);
    }

    public function skpdIndex(Request $request): JsonResponse
    {
        return $this->fastApiPage(Skpd::with('children')->orderByDesc('id'), $request, 'skpd');
    }

    public function skpdStore(Request $request): JsonResponse
    {
        $data = $request->validate([
            'nota_hitung' => ['required', 'string', 'exists:nota_hitung,no_nota'],
            'tgl' => ['nullable', 'date'],
            'tgl_jth_tempo' => ['nullable', 'date'],
            'id_ttd' => ['nullable', 'string'],
        ]);
        $skpd = $this->assessment->createSkpd(array_merge($request->all(), $data), $request->user()->username);

        return response()->json(['success' => true, 'message' => 'SKPD diterbitkan.', 'data' => $skpd], 201);
    }

    public function skpdDestroy(int $id): JsonResponse
    {
        $this->assessment->deleteSkpd($id);
        return response()->json(['success' => true, 'message' => 'SKPD dihapus.']);
    }

    // === SSPD & Host-to-Host Bank Billing ===
    public function sspdIndex(Request $request): JsonResponse
    {
        return $this->fastApiPage(Sspd::with('details')->orderByDesc('id'), $request, 'sspd');
    }

    public function sspdStore(Request $request): JsonResponse
    {
        $data = $request->validate([
            'nomor' => ['required', 'string'],
            'pembayaran' => ['nullable', 'in:1,2'],
            'tanggal' => ['nullable', 'date'],
            'ketetapan' => ['nullable', 'numeric', 'min:0'],
            'denda' => ['nullable', 'numeric', 'min:0'],
            'setoran' => ['nullable', 'numeric', 'min:0'],
        ]);
        $sspd = $this->paymentService->recordSspd(array_merge($request->all(), $data), $request->user()->username);

        return response()->json(['success' => true, 'message' => 'SSPD tercatat.', 'data' => $sspd], 201);
    }

    public function sspdDestroy(int $id): JsonResponse
    {
        $this->paymentService->voidSspd($id);
        return response()->json(['success' => true, 'message' => 'SSPD dibatalkan.']);
    }

    public function billingInquiry(string $idBilling): JsonResponse
    {
        $paid = Sspd::where('id_billing', $idBilling)->first();
        if ($paid) {
            return response()->json([
                'success' => false,
                'message' => "ID Billing {$idBilling} sudah berstatus LUNAS ({$paid->no_sspd}).",
            ], 409);
        }

        $items = $this->paymentService->lookupTagihan($idBilling);
        if (empty($items)) {
            return response()->json([
                'success' => false,
                'message' => "Tagihan dengan ID Billing {$idBilling} tidak ditemukan.",
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Tagihan ditemukan.',
            'data' => $items[0],
        ]);
    }

    public function billingPay(Request $request, string $idBilling): JsonResponse
    {
        $items = $this->paymentService->lookupTagihan($idBilling);
        if (empty($items)) {
            return response()->json([
                'success' => false,
                'message' => "Tagihan aktif dengan ID Billing {$idBilling} tidak ditemukan atau sudah lunas.",
            ], 404);
        }

        $bill = $items[0];
        $data = $request->validate([
            'kode_bank' => ['nullable', 'string', 'max:50'],
            'no_transaksi' => ['nullable', 'string', 'max:100'],
            'denda' => ['nullable', 'numeric', 'min:0'],
            'tanggal' => ['nullable', 'date'],
        ]);

        $sspd = $this->paymentService->recordSspd([
            'nomor' => $bill['nomor'],
            'pembayaran' => '2',
            'tanggal' => $data['tanggal'] ?? now()->toDateString(),
            'ketetapan' => $bill['ketetapan'],
            'denda' => $data['denda'] ?? $bill['denda'] ?? 0,
            'kode_bank' => $data['kode_bank'] ?? 'BPD_KALBAR',
            'no_transaksi' => $data['no_transaksi'] ?? null,
            'id_billing' => $idBilling,
        ], $request->user()->username);

        return response()->json([
            'success' => true,
            'message' => "Pembayaran H2H untuk ID Billing {$idBilling} berhasil.",
            'data' => $sspd,
        ], 201);
    }
}
