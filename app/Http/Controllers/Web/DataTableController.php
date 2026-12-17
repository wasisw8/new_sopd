<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\DataTableService;
use App\Services\SptpdRegistry;
use App\Support\FormatHelper;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DataTableController extends Controller
{
    public function __construct(
        private readonly DataTableService $dt
    ) {
    }

    public function query(Request $request, string $entity): JsonResponse
    {
        $entity = strtolower($entity);
        $user = $request->user();

        // Enforce module RBAC
        $perm = $this->requiredPermission($entity);
        if ($perm && (! $user || ! $user->hasMenuPermission($perm))) {
            return response()->json(['error' => 'Akses modul ditolak.'], 403);
        }

        // Dynamic SPTPD per tax type (sptpd-htl .. sptpd-wlt)
        if (str_starts_with($entity, 'sptpd-')) {
            $kode = strtoupper(substr($entity, 6));
            abort_unless(SptpdRegistry::exists($kode), 404);
            return response()->json($this->handleSptpdByKode($request, $kode));
        }

        // Dynamic Master resources (master-kecamatan, master-rekening, etc.)
        if (str_starts_with($entity, 'master-')) {
            $resource = substr($entity, 7);
            return response()->json($this->handleMaster($request, $resource));
        }

        $result = match ($entity) {
            'register' => $this->handleRegister($request),
            'pemilik' => $this->handlePemilik($request),
            'perusahaan' => $this->handlePerusahaan($request),
            'pengukuhan' => $this->handlePengukuhan($request),
            'sptpd' => $this->handleSptpdAll($request),
            'nota-hitung' => $this->handleNotaHitung($request),
            'skpd' => $this->handleSkpd($request),
            'sspd' => $this->handleSspd($request),
            'stpd' => $this->handleStpd($request),
            'skpdkb', 'skpdkbt', 'skpdlb', 'skpdn' => $this->handleKetetapanLanjutan($request, $entity),
            'teguran' => $this->handleTeguran($request),
            'surat-paksa' => $this->handleSuratPaksa($request),
            'fiskal-reklame' => $this->handleFiskal($request),
            'sptrd' => $this->handleSptrd($request),
            'skrd' => $this->handleSkrd($request),
            'ssrd' => $this->handleSsrd($request),
            'anggaran' => $this->handleAnggaran($request),
            'sts' => $this->handleSts($request),
            'users' => $this->handleUsers($request),
            default => abort(404, "DataTable entity '{$entity}' tidak ditemukan."),
        };

        return response()->json($result);
    }

    /**
     * Fast AJAX autocomplete lookup for million-row selects (WP, Pemilik, SPTPD, Nota, SKPD).
     */
    public function lookup(Request $request, string $type): JsonResponse
    {
        $q = trim((string) $request->input('q', ''));
        $limit = 20;

        $items = match (strtolower($type)) {
            'wp' => DB::table('identitas_perusahaan')
                ->select(['npwpd_perusahaan', 'nama_perusahaan', 'alamat_perusahaan'])
                ->when($q !== '', fn ($w) => $w->where('npwpd_perusahaan', 'like', "{$q}%")->orWhere('nama_perusahaan', 'like', "%{$q}%"))
                ->orderByDesc('id')->limit($limit)->get()
                ->map(fn ($r) => [
                    'value' => $r->npwpd_perusahaan,
                    'label' => "{$r->npwpd_perusahaan} — {$r->nama_perusahaan}",
                    'meta' => ['nama' => $r->nama_perusahaan, 'alamat' => $r->alamat_perusahaan],
                ]),
            'pemilik' => DB::table('identitas_pemilik')
                ->select(['npwpd_pemilik', 'nama_pemilik', 'no_identitas'])
                ->when($q !== '', fn ($w) => $w->where('npwpd_pemilik', 'like', "{$q}%")->orWhere('nama_pemilik', 'like', "%{$q}%"))
                ->orderByDesc('id')->limit($limit)->get()
                ->map(fn ($r) => [
                    'value' => $r->npwpd_pemilik,
                    'label' => "{$r->nama_pemilik} ({$r->npwpd_pemilik})",
                ]),
            'sptpd' => DB::table('sptpd')
                ->select(['no_sptpd', 'npwpd', 'jumlah'])
                ->where('status', 0)
                ->when($q !== '', fn ($w) => $w->where('no_sptpd', 'like', "{$q}%")->orWhere('npwpd', 'like', "{$q}%"))
                ->orderByDesc('no_sptpd')->limit($limit)->get()
                ->map(fn ($r) => [
                    'value' => $r->no_sptpd,
                    'label' => "{$r->no_sptpd} — {$r->npwpd} (" . FormatHelper::rupiah($r->jumlah) . ')',
                ]),
            'skpd' => DB::table('skpd')
                ->select(['no_skpd', 'nama', 'npwpd', 'jumlah', 'id_billing'])
                ->where('status', 0)
                ->when($q !== '', fn ($w) => $w->where('no_skpd', 'like', "{$q}%")->orWhere('id_billing', 'like', "{$q}%")->orWhere('nama', 'like', "%{$q}%"))
                ->orderByDesc('id')->limit($limit)->get()
                ->map(fn ($r) => [
                    'value' => $r->no_skpd,
                    'label' => "{$r->no_skpd} — {$r->nama} (" . FormatHelper::rupiah($r->jumlah) . ')',
                    'meta' => ['jumlah' => (int) $r->jumlah, 'billing' => (string) $r->id_billing],
                ]),
            default => collect(),
        };

        return response()->json(['items' => $items->values()->all()]);
    }

    private function requiredPermission(string $entity): ?string
    {
        return match (true) {
            in_array($entity, ['register', 'pemilik', 'perusahaan', 'pengukuhan'], true) => 'C',
            $entity === 'sptpd' || str_starts_with($entity, 'sptpd-') => 'D',
            in_array($entity, ['nota-hitung', 'skpd'], true) => 'E',
            in_array($entity, ['sspd', 'sptrd', 'skrd', 'ssrd'], true) => 'F',
            in_array($entity, ['stpd', 'skpdkb', 'skpdkbt', 'skpdlb', 'skpdn', 'teguran', 'surat-paksa', 'fiskal-reklame'], true) => 'H',
            in_array($entity, ['anggaran', 'sts'], true) => 'Y',
            $entity === 'users' || str_starts_with($entity, 'master-') => 'B',
            default => null,
        };
    }

    private function handleRegister(Request $request): array
    {
        $status = strtoupper((string) $request->input('status', ''));
        $q = DB::table('register');
        if ($status !== '') {
            $q->where('status_laporan', $status);
        }

        return $this->dt->execute($q, $request, [
            'table' => 'register',
            'select' => ['id', 'no_daftar', 'tgl_daftar', 'nama_perusahaan', 'alamat_perusahaan', 'nama_pemilik', 'telp_pemilik', 'perkiraan_omset', 'status_laporan'],
            'searchable' => ['no_daftar', 'nama_perusahaan', 'nama_pemilik'],
            'prefixSearch' => ['no_daftar'],
            'sortable' => ['no_daftar' => 'no_daftar', 'nama_perusahaan' => 'nama_perusahaan', 'tgl_daftar' => 'tgl_daftar', 'perkiraan_omset' => 'perkiraan_omset'],
            'defaultSort' => ['id', 'desc'],
            'isFiltered' => $status !== '',
            'transform' => fn ($r) => [
                'id' => $r->id,
                'no_daftar' => $r->no_daftar,
                'tgl_daftar' => $r->tgl_daftar,
                'nama_perusahaan' => $r->nama_perusahaan,
                'alamat_perusahaan' => $r->alamat_perusahaan,
                'nama_pemilik' => $r->nama_pemilik,
                'telp_pemilik' => $r->telp_pemilik ?? '-',
                'omset_fmt' => FormatHelper::rupiah($r->perkiraan_omset),
                'status_laporan' => $r->status_laporan,
                'approve_url' => route('pendaftaran.register.approve', $r->id),
                'delete_url' => route('pendaftaran.register.destroy', $r->id),
            ],
        ]);
    }

    private function handlePemilik(Request $request): array
    {
        return $this->dt->execute(DB::table('identitas_pemilik'), $request, [
            'table' => 'identitas_pemilik',
            'select' => ['id', 'npwpd_pemilik', 'jns_identitas', 'no_identitas', 'nama_pemilik', 'alamat_pemilik', 'hp', 'email'],
            'searchable' => ['npwpd_pemilik', 'nama_pemilik', 'no_identitas'],
            'prefixSearch' => ['npwpd_pemilik', 'no_identitas'],
            'sortable' => ['npwpd_pemilik' => 'npwpd_pemilik', 'nama_pemilik' => 'nama_pemilik', 'id' => 'id'],
            'defaultSort' => ['id', 'desc'],
            'transform' => fn ($r) => [
                'id' => $r->id,
                'npwpd_pemilik' => $r->npwpd_pemilik,
                'jns_identitas' => $r->jns_identitas ?? 'KTP',
                'no_identitas' => $r->no_identitas ?? '-',
                'nama_pemilik' => $r->nama_pemilik,
                'alamat_pemilik' => $r->alamat_pemilik ?? '-',
                'hp' => $r->hp ?? '-',
                'email' => $r->email ?? '',
                'delete_url' => route('pendaftaran.pemilik.destroy', $r->id),
            ],
        ]);
    }

    private function handlePerusahaan(Request $request): array
    {
        $status = strtoupper((string) $request->input('status', ''));
        $q = DB::table('identitas_perusahaan');
        if ($status !== '') {
            $q->where('status_aktip', $status);
        }

        return $this->dt->execute($q, $request, [
            'table' => 'identitas_perusahaan',
            'select' => ['id', 'npwpd_perusahaan', 'nama_perusahaan', 'alamat_perusahaan', 'telp', 'npwpd_pemilik', 'nama_pemilik', 'status_aktip'],
            'searchable' => ['npwpd_perusahaan', 'nama_perusahaan', 'nama_pemilik', 'alamat_perusahaan'],
            'prefixSearch' => ['npwpd_perusahaan'],
            'sortable' => ['npwpd_perusahaan' => 'npwpd_perusahaan', 'nama_perusahaan' => 'nama_perusahaan', 'id' => 'id'],
            'defaultSort' => ['id', 'desc'],
            'isFiltered' => $status !== '',
            'transform' => fn ($r) => [
                'id' => $r->id,
                'npwpd_perusahaan' => $r->npwpd_perusahaan,
                'nama_perusahaan' => $r->nama_perusahaan,
                'alamat_perusahaan' => $r->alamat_perusahaan ?? '-',
                'telp' => $r->telp ?? '-',
                'npwpd_pemilik' => $r->npwpd_pemilik ?? '-',
                'nama_pemilik' => $r->nama_pemilik ?? '-',
                'status_aktip' => $r->status_aktip ?: 'AKTIF',
                'delete_url' => route('pendaftaran.perusahaan.destroy', $r->id),
            ],
        ]);
    }

    private function handlePengukuhan(Request $request): array
    {
        return $this->dt->execute(DB::table('pengukuhan'), $request, [
            'table' => 'pengukuhan',
            'select' => ['id', 'no_ukuh', 'npwpd', 'nama', 'alamat', 'kewajiban'],
            'searchable' => ['no_ukuh', 'npwpd', 'nama'],
            'prefixSearch' => ['no_ukuh', 'npwpd'],
            'sortable' => ['no_ukuh' => 'no_ukuh', 'npwpd' => 'npwpd', 'id' => 'id'],
            'defaultSort' => ['id', 'desc'],
            'transform' => fn ($r) => [
                'id' => $r->id,
                'no_ukuh' => $r->no_ukuh,
                'npwpd' => $r->npwpd,
                'nama' => $r->nama,
                'alamat' => $r->alamat ?? '-',
                'kewajiban' => $r->kewajiban ?? '-',
                'print_url' => route('pendaftaran.pengukuhan.print', $r->id),
                'delete_url' => route('pendaftaran.pengukuhan.destroy', $r->id),
            ],
        ]);
    }

    private function handleSptpdAll(Request $request): array
    {
        $kode = strtoupper((string) $request->input('kode', ''));
        $q = DB::table('sptpd')
            ->leftJoin('identitas_perusahaan', 'sptpd.npwpd', '=', 'identitas_perusahaan.npwpd_perusahaan');

        if ($kode !== '' && SptpdRegistry::exists($kode)) {
            $q->where(function ($w) use ($kode) {
                $w->where('sptpd.no_sptpd', 'like', "%/{$kode}/%")
                    ->orWhere('sptpd.no_sptpd', 'like', "%.{$kode}.%");
            });
        }

        return $this->dt->execute($q, $request, [
            'table' => 'sptpd',
            'select' => [
                'sptpd.no_sptpd', 'sptpd.npwpd', 'sptpd.tanggal', 'sptpd.masa_pajak1', 'sptpd.masa_pajak2',
                'sptpd.tahun', 'sptpd.jumlah', 'sptpd.status', 'sptpd.id_billing',
                'identitas_perusahaan.nama_perusahaan',
            ],
            'searchable' => ['sptpd.no_sptpd', 'sptpd.npwpd', 'identitas_perusahaan.nama_perusahaan'],
            'prefixSearch' => ['sptpd.no_sptpd', 'sptpd.npwpd'],
            'sortable' => ['no_sptpd' => 'sptpd.no_sptpd', 'tanggal' => 'sptpd.tanggal', 'npwpd' => 'sptpd.npwpd', 'status' => 'sptpd.status'],
            'defaultSort' => ['sptpd.created', 'desc'],
            'isFiltered' => $kode !== '',
            'transform' => function ($r) {
                $k = SptpdRegistry::detectKodeFromNoSptpd($r->no_sptpd);
                return [
                    'no_sptpd' => $r->no_sptpd,
                    'tanggal' => $r->tanggal ?? '-',
                    'npwpd' => $r->npwpd,
                    'nama_perusahaan' => $r->nama_perusahaan ?? '-',
                    'masa' => "{$r->masa_pajak1}–{$r->masa_pajak2} / {$r->tahun}",
                    'id_billing' => $r->id_billing ? (string) $r->id_billing : '-',
                    'jumlah_fmt' => FormatHelper::rupiah($r->jumlah),
                    'status' => (int) $r->status,
                    'kode' => $k,
                    'nhp_url' => route('penetapan.nota.create', ['sptpd' => $r->no_sptpd]),
                    'kode_url' => route('pendataan.sptpd.index', $k),
                ];
            },
        ]);
    }

    private function handleSptpdByKode(Request $request, string $kode): array
    {
        $meta = SptpdRegistry::get($kode);
        $table = $meta['table'];
        $compCol = $meta['company_col'];
        $omsetCol = $kode === 'REK' ? 'ketetapan' : 'omset';

        return $this->dt->execute(DB::table($table), $request, [
            'table' => $table,
            'select' => ['id', 'no_sptpd', 'npwpd', "{$compCol} as nama_perusahaan", 'alamat', 'tgl_diterima', 'masa_pajak1', 'masa_pajak2', "{$omsetCol} as omset_val", 'jml_bayar', 'status'],
            'searchable' => ['no_sptpd', 'npwpd', $compCol],
            'prefixSearch' => ['no_sptpd', 'npwpd'],
            'sortable' => ['id' => 'id', 'no_sptpd' => 'no_sptpd', 'tgl_diterima' => 'tgl_diterima', 'jml_bayar' => 'jml_bayar'],
            'defaultSort' => ['id', 'desc'],
            'transform' => fn ($r) => [
                'id' => $r->id,
                'no_sptpd' => $r->no_sptpd,
                'tgl_diterima' => $r->tgl_diterima ?? '-',
                'npwpd' => $r->npwpd,
                'nama_perusahaan' => $r->nama_perusahaan ?? '-',
                'alamat' => $r->alamat ?? '-',
                'masa' => "{$r->masa_pajak1} s/d {$r->masa_pajak2}",
                'omset_fmt' => FormatHelper::rupiah($r->omset_val ?? 0),
                'bayar_fmt' => FormatHelper::rupiah($r->jml_bayar ?? 0),
                'status' => (int) $r->status,
                'edit_url' => route('pendataan.sptpd.edit', [$kode, $r->id]),
                'delete_url' => route('pendataan.sptpd.destroy', [$kode, $r->id]),
            ],
        ]);
    }

    private function handleNotaHitung(Request $request): array
    {
        $status = $request->input('status', '');
        $q = DB::table('nota_hitung');
        if (in_array((string) $status, ['0', '1'], true)) {
            $q->where('status', (int) $status);
        }

        return $this->dt->execute($q, $request, [
            'table' => 'nota_hitung',
            'select' => ['id', 'no_nota', 'tgl', 'sptpd', 'npwpd', 'nama_perusahaan', 'nama_sptpd', 'jumlah', 'status'],
            'searchable' => ['no_nota', 'sptpd', 'npwpd', 'nama_perusahaan'],
            'prefixSearch' => ['no_nota', 'sptpd', 'npwpd'],
            'sortable' => ['id' => 'id', 'no_nota' => 'no_nota', 'tgl' => 'tgl', 'status' => 'status'],
            'defaultSort' => ['id', 'desc'],
            'isFiltered' => $status !== '',
            'transform' => fn ($r) => [
                'id' => $r->id,
                'no_nota' => $r->no_nota,
                'tgl' => $r->tgl ?? '-',
                'sptpd' => $r->sptpd,
                'npwpd' => $r->npwpd,
                'nama_perusahaan' => $r->nama_perusahaan ?? '-',
                'nama_sptpd' => $r->nama_sptpd ?? '-',
                'jumlah_fmt' => FormatHelper::rupiah($r->jumlah),
                'status' => (int) $r->status,
                'skpd_url' => route('penetapan.skpd.create', ['nota' => $r->no_nota]),
                'delete_url' => route('penetapan.nota.destroy', $r->id),
            ],
        ]);
    }

    private function handleSkpd(Request $request): array
    {
        $status = $request->input('status', '');
        $q = DB::table('skpd');
        if (in_array((string) $status, ['0', '1'], true)) {
            $q->where('status', (int) $status);
        }

        return $this->dt->execute($q, $request, [
            'table' => 'skpd',
            'select' => ['id', 'no_skpd', 'nota_hitung', 'id_billing', 'npwpd', 'nama', 'tgl_jth_tempo', 'jumlah', 'status'],
            'searchable' => ['no_skpd', 'id_billing', 'npwpd', 'nama', 'nota_hitung'],
            'prefixSearch' => ['no_skpd', 'id_billing', 'npwpd'],
            'sortable' => ['id' => 'id', 'no_skpd' => 'no_skpd', 'tgl_jth_tempo' => 'tgl_jth_tempo', 'status' => 'status'],
            'defaultSort' => ['id', 'desc'],
            'isFiltered' => $status !== '',
            'transform' => fn ($r) => [
                'id' => $r->id,
                'no_skpd' => $r->no_skpd,
                'nota_hitung' => $r->nota_hitung ?? '-',
                'id_billing' => $r->id_billing ? (string) $r->id_billing : '-',
                'npwpd' => $r->npwpd,
                'nama' => $r->nama ?? '-',
                'tgl_jth_tempo' => $r->tgl_jth_tempo ?? '-',
                'jumlah_fmt' => FormatHelper::rupiah($r->jumlah),
                'status' => (int) $r->status,
                'pay_url' => route('pembayaran.sspd.create', ['q' => $r->no_skpd]),
                'print_url' => route('penetapan.skpd.print', $r->id),
                'delete_url' => route('penetapan.skpd.destroy', $r->id),
            ],
        ]);
    }

    private function handleSspd(Request $request): array
    {
        $channel = (string) $request->input('channel', '');
        $q = DB::table('sspd');
        if ($channel === '2') {
            $q->whereIn('pembayaran', ['2', 'BANK', 'bank', 'Bank']);
        } elseif ($channel === '1') {
            $q->whereIn('pembayaran', ['1', 'BKP', 'bkp', 'LOKET', 'loket']);
        }

        return $this->dt->execute($q, $request, [
            'table' => 'sspd',
            'select' => ['id', 'no_sspd', 'tanggal', 'nomor', 'id_billing', 'npwpd', 'nama_perusahaan', 'pembayaran', 'kode_bank', 'ketetapan', 'denda', 'total_setoran'],
            'searchable' => ['no_sspd', 'nomor', 'id_billing', 'npwpd', 'nama_perusahaan'],
            'prefixSearch' => ['no_sspd', 'nomor', 'id_billing', 'npwpd'],
            'sortable' => ['id' => 'id', 'no_sspd' => 'no_sspd', 'tanggal' => 'tanggal', 'total_setoran' => 'total_setoran'],
            'defaultSort' => ['id', 'desc'],
            'isFiltered' => $channel !== '',
            'transform' => function ($r) {
                $isBank = in_array(strtoupper((string) $r->pembayaran), ['2', 'BANK'], true);
                return [
                    'id' => $r->id,
                    'no_sspd' => $r->no_sspd,
                    'tanggal' => $r->tanggal ?? '-',
                    'nomor' => $r->nomor ?? '-',
                    'id_billing' => $r->id_billing ? (string) $r->id_billing : '-',
                    'npwpd' => $r->npwpd ?? '-',
                    'nama_perusahaan' => $r->nama_perusahaan ?? '-',
                    'is_bank' => $isBank,
                    'channel_label' => $isBank ? ('Bank ' . ($r->kode_bank ?: 'H2H')) : 'Loket / BKP',
                    'ketetapan_fmt' => FormatHelper::rupiah($r->ketetapan),
                    'denda_fmt' => FormatHelper::rupiah($r->denda),
                    'total_fmt' => FormatHelper::rupiah($r->total_setoran),
                    'print_url' => route('pembayaran.sspd.print', $r->id),
                    'delete_url' => route('pembayaran.sspd.destroy', $r->id),
                ];
            },
        ]);
    }

    private function handleStpd(Request $request): array
    {
        return $this->dt->execute(DB::table('stpd'), $request, [
            'table' => 'stpd',
            'select' => ['id', 'no_stpd', 'tanggal', 'no_skpd', 'npwpd', 'nama', 'tanggal_tempo', 'jumlah', 'status'],
            'searchable' => ['no_stpd', 'no_skpd', 'npwpd', 'nama'],
            'prefixSearch' => ['no_stpd', 'no_skpd', 'npwpd'],
            'sortable' => ['id' => 'id', 'no_stpd' => 'no_stpd', 'tanggal' => 'tanggal', 'jumlah' => 'jumlah'],
            'defaultSort' => ['id', 'desc'],
            'transform' => fn ($r) => [
                'id' => $r->id, 'no_stpd' => $r->no_stpd, 'tanggal' => $r->tanggal, 'no_skpd' => $r->no_skpd,
                'npwpd' => $r->npwpd, 'nama' => $r->nama, 'tanggal_tempo' => $r->tanggal_tempo,
                'jumlah_fmt' => FormatHelper::rupiah($r->jumlah), 'status' => (int) $r->status,
                'print_url' => route('penagihan.stpd.print', $r->id),
                'delete_url' => route('penagihan.stpd.destroy', $r->id),
            ],
        ]);
    }

    private function handleKetetapanLanjutan(Request $request, string $jenis): array
    {
        $noCol = "no_{$jenis}";
        $tglCol = $jenis === 'skpdkbt' ? 'tanggal' : 'tgl';
        $dpCol = match ($jenis) {
            'skpdkbt' => 'dasar_pajak',
            'skpdlb' => 'pajak_terhutang',
            default => 'dasar_pengenaan',
        };
        $setCol = $jenis === 'skpdlb' ? 'jumlah_setoran' : 'setoran';
        $valCol = match ($jenis) {
            'skpdkbt' => 'total',
            'skpdlb' => 'jumlah_lebih',
            'skpdn' => 'pokok',
            default => 'jumlah',
        };

        return $this->dt->execute(DB::table($jenis), $request, [
            'table' => $jenis,
            'select' => ['id', "{$noCol} as no_doc", 'npwpd', "{$tglCol} as tgl_doc", "{$dpCol} as dp_val", "{$setCol} as set_val", "{$valCol} as ket_val"],
            'searchable' => [$noCol, 'npwpd'],
            'prefixSearch' => [$noCol, 'npwpd'],
            'sortable' => ['id' => 'id', 'no_doc' => $noCol, 'tgl_doc' => $tglCol],
            'defaultSort' => ['id', 'desc'],
            'transform' => fn ($r) => [
                'id' => $r->id, 'no_doc' => $r->no_doc, 'npwpd' => $r->npwpd, 'tgl_doc' => $r->tgl_doc,
                'dp_fmt' => FormatHelper::rupiah($r->dp_val), 'set_fmt' => FormatHelper::rupiah($r->set_val),
                'ket_fmt' => FormatHelper::rupiah($r->ket_val),
                'delete_url' => route('penagihan.ketetapan.destroy', [$jenis, $r->id]),
            ],
        ]);
    }

    private function handleTeguran(Request $request): array
    {
        $level = (int) $request->input('level', 1);
        $tbl = match ($level) {
            0 => 'surat_tegur', 1 => 'surat_tegur2', 2 => 'surat_tegur3', 3 => 'surat_tegur4', default => 'surat_tegur2',
        };
        $cols = $level === 0
            ? ['id_surat_tegur', 'no_teguran', 'tgl_surat', 'npwpd', 'pemilik_pimpinan', 'jenis_pajak as ref_col']
            : ['id_surat_tegur', 'no_teguran', 'tgl_surat', 'npwpd', 'pemilik_pimpinan', 'no_skpd as ref_col', 'total'];

        return $this->dt->execute(DB::table($tbl), $request, [
            'table' => $tbl,
            'select' => $cols,
            'searchable' => $level === 0 ? ['no_teguran', 'npwpd'] : ['no_teguran', 'npwpd', 'no_skpd'],
            'prefixSearch' => ['no_teguran', 'npwpd'],
            'sortable' => ['id' => 'id_surat_tegur', 'no_teguran' => 'no_teguran', 'tgl_surat' => 'tgl_surat'],
            'defaultSort' => ['id_surat_tegur', 'desc'],
            'transform' => fn ($r) => [
                'id' => $r->id_surat_tegur, 'no_teguran' => $r->no_teguran, 'tgl_surat' => $r->tgl_surat,
                'npwpd' => $r->npwpd, 'pemilik' => $r->pemilik_pimpinan ?? '-', 'ref_col' => $r->ref_col ?? '-',
                'total_fmt' => FormatHelper::rupiah($r->total ?? 0),
                'print_url' => route('penagihan.teguran.print', [$level, $r->id_surat_tegur]),
                'delete_url' => route('penagihan.teguran.destroy', [$level, $r->id_surat_tegur]),
            ],
        ]);
    }

    private function handleSuratPaksa(Request $request): array
    {
        return $this->dt->execute(DB::table('surat_paksa'), $request, [
            'table' => 'surat_paksa',
            'select' => ['id_surat_paksa', 'nomor', 'tanggal', 'no_sk', 'no_surat_tegur', 'penerima', 'alamat_penerima'],
            'searchable' => ['nomor', 'no_sk', 'penerima'],
            'prefixSearch' => ['nomor', 'no_sk'],
            'sortable' => ['id' => 'id_surat_paksa', 'nomor' => 'nomor', 'tanggal' => 'tanggal'],
            'defaultSort' => ['id_surat_paksa', 'desc'],
            'transform' => fn ($r) => [
                'id' => $r->id_surat_paksa, 'nomor' => $r->nomor, 'tanggal' => $r->tanggal,
                'no_sk' => $r->no_sk, 'no_surat_tegur' => $r->no_surat_tegur,
                'penerima' => $r->penerima, 'alamat_penerima' => $r->alamat_penerima,
                'print_url' => route('penagihan.paksa.print', $r->id_surat_paksa),
                'delete_url' => route('penagihan.paksa.destroy', $r->id_surat_paksa),
            ],
        ]);
    }

    private function handleFiskal(Request $request): array
    {
        return $this->dt->execute(DB::table('fiskal_reklame'), $request, [
            'table' => 'fiskal_reklame',
            'select' => ['id', 'no_fiskal', 'no_sspd', 'no_skpd', 'npwpd', 'jumlah'],
            'searchable' => ['no_fiskal', 'no_sspd', 'no_skpd', 'npwpd'],
            'prefixSearch' => ['no_fiskal', 'no_sspd', 'npwpd'],
            'sortable' => ['id' => 'id', 'no_fiskal' => 'no_fiskal'],
            'defaultSort' => ['id', 'desc'],
            'transform' => fn ($r) => [
                'id' => $r->id, 'no_fiskal' => $r->no_fiskal, 'no_sspd' => $r->no_sspd,
                'no_skpd' => $r->no_skpd, 'npwpd' => $r->npwpd, 'jumlah_fmt' => FormatHelper::rupiah($r->jumlah),
                'print_url' => route('penagihan.fiskal.print', $r->id),
                'delete_url' => route('penagihan.fiskal.destroy', $r->id),
            ],
        ]);
    }

    private function handleSptrd(Request $request): array
    {
        return $this->dt->execute(DB::table('sptrd'), $request, [
            'table' => 'sptrd',
            'select' => ['id', 'no_sptrd', 'npwpd', 'tanggal', 'jumlah', 'status'],
            'searchable' => ['no_sptrd', 'npwpd'],
            'prefixSearch' => ['no_sptrd', 'npwpd'],
            'sortable' => ['id' => 'id', 'no_sptrd' => 'no_sptrd', 'tanggal' => 'tanggal'],
            'defaultSort' => ['id', 'desc'],
            'transform' => fn ($r) => [
                'id' => $r->id, 'no_sptrd' => $r->no_sptrd, 'npwpd' => $r->npwpd, 'tanggal' => $r->tanggal,
                'jumlah_fmt' => FormatHelper::rupiah($r->jumlah), 'status' => (int) $r->status,
                'delete_url' => route('retribusi.sptrd.destroy', $r->id),
            ],
        ]);
    }

    private function handleSkrd(Request $request): array
    {
        return $this->dt->execute(DB::table('skrd'), $request, [
            'table' => 'skrd',
            'select' => ['id', 'no_skrd', 'tgl', 'npwpd', 'nama', 'lokasi_pasar', 'jumlah', 'status'],
            'searchable' => ['no_skrd', 'npwpd', 'nama'],
            'prefixSearch' => ['no_skrd', 'npwpd'],
            'sortable' => ['id' => 'id', 'no_skrd' => 'no_skrd', 'tgl' => 'tgl'],
            'defaultSort' => ['id', 'desc'],
            'transform' => fn ($r) => [
                'id' => $r->id, 'no_skrd' => $r->no_skrd, 'tgl' => $r->tgl, 'npwpd' => $r->npwpd,
                'nama' => $r->nama, 'lokasi_pasar' => $r->lokasi_pasar ?? '-',
                'jumlah_fmt' => FormatHelper::rupiah($r->jumlah), 'status' => (int) $r->status,
                'print_url' => route('retribusi.skrd.print', $r->id),
                'delete_url' => route('retribusi.skrd.destroy', $r->id),
            ],
        ]);
    }

    private function handleSsrd(Request $request): array
    {
        return $this->dt->execute(DB::table('ssrd'), $request, [
            'table' => 'ssrd',
            'select' => ['id', 'no_ssrd', 'tanggal', 'nomor', 'npwpd', 'nama_perusahaan', 'pembayaran', 'total_setoran'],
            'searchable' => ['no_ssrd', 'nomor', 'npwpd', 'nama_perusahaan'],
            'prefixSearch' => ['no_ssrd', 'nomor', 'npwpd'],
            'sortable' => ['id' => 'id', 'no_ssrd' => 'no_ssrd', 'tanggal' => 'tanggal'],
            'defaultSort' => ['id', 'desc'],
            'transform' => fn ($r) => [
                'id' => $r->id, 'no_ssrd' => $r->no_ssrd, 'tanggal' => $r->tanggal, 'nomor' => $r->nomor,
                'npwpd' => $r->npwpd, 'nama_perusahaan' => $r->nama_perusahaan,
                'channel_label' => in_array(strtoupper((string) $r->pembayaran), ['2', 'BANK'], true) ? 'Bank H2H' : 'Loket',
                'total_fmt' => FormatHelper::rupiah($r->total_setoran),
                'print_url' => route('retribusi.ssrd.print', $r->id),
                'delete_url' => route('retribusi.ssrd.destroy', $r->id),
            ],
        ]);
    }

    private function handleAnggaran(Request $request): array
    {
        return $this->dt->execute(DB::table('trdrka'), $request, [
            'table' => 'trdrka',
            'select' => ['id', 'no_trdrka', 'kd_rek5', 'nm_rek5', 'nm_kegiatan', 'nilai', 'nilai_ubah'],
            'searchable' => ['no_trdrka', 'kd_rek5', 'nm_rek5', 'nm_kegiatan'],
            'prefixSearch' => ['no_trdrka', 'kd_rek5'],
            'sortable' => ['id' => 'id', 'kd_rek5' => 'kd_rek5', 'nilai' => 'nilai'],
            'defaultSort' => ['id', 'desc'],
            'transform' => fn ($r) => [
                'id' => $r->id, 'no_trdrka' => $r->no_trdrka, 'kd_rek5' => $r->kd_rek5,
                'nm_rek5' => $r->nm_rek5, 'nm_kegiatan' => $r->nm_kegiatan,
                'nilai_fmt' => FormatHelper::rupiah($r->nilai), 'nilai_ubah_fmt' => FormatHelper::rupiah($r->nilai_ubah),
                'delete_url' => route('realisasi.anggaran.destroy', $r->id),
            ],
        ]);
    }

    private function handleSts(Request $request): array
    {
        return $this->dt->execute(DB::table('hsts'), $request, [
            'table' => 'hsts',
            'select' => ['nosts', 'tglsts', 'bank', 'norek', 'jumlah'],
            'searchable' => ['nosts', 'bank', 'norek'],
            'prefixSearch' => ['nosts'],
            'sortable' => ['nosts' => 'nosts', 'tglsts' => 'tglsts', 'jumlah' => 'jumlah'],
            'defaultSort' => ['tglsts', 'desc'],
            'transform' => fn ($r) => [
                'nosts' => $r->nosts, 'tglsts' => $r->tglsts, 'bank' => $r->bank, 'norek' => $r->norek,
                'jumlah_fmt' => FormatHelper::rupiah($r->jumlah),
                'print_url' => route('realisasi.sts.print', ['nosts' => $r->nosts]),
                'delete_url' => route('realisasi.sts.destroy'),
            ],
        ]);
    }

    private function handleUsers(Request $request): array
    {
        $q = DB::table('admin')->leftJoin('menu_modul', 'admin.id_modul', '=', 'menu_modul.id_modul');
        return $this->dt->execute($q, $request, [
            'table' => 'admin',
            'select' => ['admin.id', 'admin.username', 'admin.nama', 'admin.nip', 'admin.bagian', 'admin.id_modul', 'admin.app', 'menu_modul.nm_modul'],
            'searchable' => ['admin.username', 'admin.nama', 'admin.nip'],
            'prefixSearch' => ['admin.username'],
            'sortable' => ['id' => 'admin.id', 'username' => 'admin.username', 'nama' => 'admin.nama'],
            'defaultSort' => ['admin.id', 'asc'],
            'transform' => fn ($r) => [
                'id' => $r->id, 'username' => $r->username, 'nama' => $r->nama, 'nip' => $r->nip ?? '-',
                'bagian' => $r->bagian ?? '-', 'id_modul' => $r->id_modul, 'role' => $r->nm_modul ?? $r->id_modul,
                'app' => (int) $r->app, 'delete_url' => route('master.users.destroy', $r->id),
            ],
        ]);
    }

    private function handleMaster(Request $request, string $resource): array
    {
        $map = [
            'kecamatan' => ['table' => 'kecamatan', 'pk' => 'id', 'cols' => ['id', 'kode_kecamatan', 'nama_kecamatan'], 'search' => ['kode_kecamatan', 'nama_kecamatan'], 'sort' => 'kode_kecamatan'],
            'kelurahan' => ['table' => 'kelurahan', 'pk' => 'id', 'cols' => ['id', 'kode_kecamatan', 'kode_kelurahan', 'nama_kelurahan'], 'search' => ['kode_kelurahan', 'nama_kelurahan', 'kode_kecamatan'], 'sort' => 'kode_kelurahan'],
            'rekening' => ['table' => 'master_rekening', 'pk' => 'id', 'cols' => ['id', 'kd_rek', 'nm_rek', 'jns_pajak', 'tarif_pajak', 'status_aktif'], 'search' => ['kd_rek', 'nm_rek', 'jns_pajak'], 'sort' => 'kd_rek'],
            'sptpd' => ['table' => 'master_sptpd', 'pk' => 'id', 'cols' => ['id', 'kode_sptpd', 'nama_sptpd', 'kode_tbp', 'kode_pajak'], 'search' => ['kode_sptpd', 'nama_sptpd'], 'sort' => 'id'],
            'jenis-usaha' => ['table' => 'jenis_usaha', 'pk' => 'id_usaha', 'cols' => ['id_usaha', 'kd_jns', 'nm_usaha'], 'search' => ['kd_jns', 'nm_usaha'], 'sort' => 'kd_jns'],
            'tarif-reklame' => ['table' => 'tarif_reklame', 'pk' => 'id', 'cols' => ['id', 'kd_rek_reklame', 'lokasi', 'waktu', 'tarif', 'nsl'], 'search' => ['kd_rek_reklame', 'lokasi'], 'sort' => 'id'],
            'target-pajak' => ['table' => 'target_pajak', 'pk' => 'id', 'cols' => ['id', 'jenis_pajak', 'nama_pajak', 'tahun', 'target', 'jml_wp'], 'search' => ['jenis_pajak', 'nama_pajak'], 'sort' => 'tahun'],
            'tanda-tangan' => ['table' => 'master_tanda_tangan', 'pk' => 'id', 'cols' => ['id', 'nama_ttd', 'nip_ttd', 'jabatan_ttd', 'status_jabatan'], 'search' => ['nama_ttd', 'nip_ttd', 'jabatan_ttd'], 'sort' => 'status_jabatan'],
        ];
        abort_unless(isset($map[$resource]), 404);
        $cfg = $map[$resource];
        $sortable = [];
        foreach ($cfg['cols'] as $c) {
            $sortable[$c] = $c;
        }

        return $this->dt->execute(DB::table($cfg['table']), $request, [
            'table' => $cfg['table'],
            'select' => $cfg['cols'],
            'searchable' => $cfg['search'],
            'prefixSearch' => [$cfg['search'][0]],
            'sortable' => $sortable,
            'defaultSort' => [$cfg['sort'], 'asc'],
            'transform' => function ($r) use ($cfg, $resource) {
                $arr = (array) $r;
                $pk = $arr[$cfg['pk']];
                $arr['_pk'] = $pk;
                $arr['delete_url'] = route('master.resource.destroy', [$resource, $pk]);
                return $arr;
            },
        ]);
    }
}
