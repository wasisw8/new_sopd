<?php

namespace App\Services;

use App\Models\TargetPajak;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReportService
{
    public const CATALOG = [
        'realisasi-pajak' => [
            'title' => 'Laporan Realisasi Penerimaan Pajak (SSPD)',
            'desc' => 'Rekap setoran pajak daerah berdasarkan periode tanggal, jenis pajak, dan kanal bayar.',
            'code' => 'I10',
        ],
        'target-realisasi' => [
            'title' => 'Laporan Target APBD vs Realisasi Pajak',
            'desc' => 'Perbandingan target APBD dengan realisasi SSPD dan persentase capaian per jenis pajak.',
            'code' => 'I8',
        ],
        'ketetapan-skpd' => [
            'title' => 'Laporan Daftar Ketetapan Pajak (SKPD)',
            'desc' => 'Daftar SKPD terbit lengkap dengan nomor kohir, ID Billing, jatuh tempo, dan status bayar.',
            'code' => 'I33',
        ],
        'tunggakan-piutang' => [
            'title' => 'Laporan Tunggakan & Piutang Pajak Daerah',
            'desc' => 'Daftar SKPD belum lunas beserta umur tunggakan (hari) dan estimasi sanksi 2%/bulan.',
            'code' => 'I16',
        ],
        'daftar-wp' => [
            'title' => 'Laporan Wajib Pajak Daerah (BK-06)',
            'desc' => 'Direktori identitas perusahaan dan pemilik wajib pajak daerah aktif.',
            'code' => 'M9',
        ],
        'rekon-bank' => [
            'title' => 'Pembukuan & Rekonsiliasi Penerimaan (Loket / Bank / STS)',
            'desc' => 'Rekapitulasi penerimaan harian SSPD beserta daftar penyetoran STS Kas Daerah.',
            'code' => 'F4',
        ],
        'surat-teguran' => [
            'title' => 'Laporan Penagihan (Teguran, STPD, & Surat Paksa)',
            'desc' => 'Monitoring penerbitan surat teguran, STPD, dan surat paksa terhadap piutang pajak.',
            'code' => 'H5',
        ],
        'retribusi' => [
            'title' => 'Laporan Penerimaan Retribusi Daerah (SSRD)',
            'desc' => 'Daftar setoran retribusi daerah (pasar/pelayanan) beserta rincian SKRD.',
            'code' => 'F6',
        ],
    ];

    public function build(string $slug, array $filters = []): array
    {
        abort_unless(isset(self::CATALOG[$slug]), 404, 'Jenis laporan tidak ditemukan.');
        $meta = self::CATALOG[$slug];
        $from = $filters['from'] ?? Carbon::now()->startOfYear()->toDateString();
        $to = $filters['to'] ?? Carbon::now()->toDateString();
        $kode = strtoupper((string) ($filters['kode'] ?? ''));

        $result = match ($slug) {
            'realisasi-pajak' => $this->realisasiPajak($from, $to, $kode, (string) ($filters['channel'] ?? '')),
            'target-realisasi' => $this->targetRealisasi((int) ($filters['tahun'] ?? date('Y'))),
            'ketetapan-skpd' => $this->ketetapanSkpd($from, $to, $kode, (string) ($filters['status'] ?? '')),
            'tunggakan-piutang' => $this->tunggakanPiutang($kode),
            'daftar-wp' => $this->daftarWp((string) ($filters['q'] ?? '')),
            'rekon-bank' => $this->rekonBank($from, $to),
            'surat-teguran' => $this->suratTeguran($from, $to),
            'retribusi' => $this->retribusi($from, $to),
        };

        return array_merge([
            'slug' => $slug,
            'title' => $meta['title'],
            'desc' => $meta['desc'],
            'code' => $meta['code'],
            'filters' => ['from' => $from, 'to' => $to, 'kode' => $kode],
        ], $result);
    }

    public function toCsv(array $report): string
    {
        $fp = fopen('php://temp', 'r+');
        $this->writeCsvToStream($fp, $report);
        rewind($fp);
        $csv = stream_get_contents($fp);
        fclose($fp);

        return (string) $csv;
    }

    /**
     * Stream CSV rows directly to an open output handle with O(1) PHP memory overhead.
     */
    public function writeCsvToStream($handle, array $report): void
    {
        fwrite($handle, "\xEF\xBB\xBF");
        fputcsv($handle, $report['columns']);
        foreach ($report['rows'] as $row) {
            fputcsv($handle, array_values($row));
        }
    }

    private function realisasiPajak(string $from, string $to, string $kode, string $channel): array
    {
        $q = DB::table('sspd')
            ->select(['no_sspd', 'tanggal', 'npwpd', 'nama_perusahaan', 'kode_pajak', 'pembayaran', 'ketetapan', 'denda', 'total_setoran'])
            ->whereBetween('tanggal', [$from, $to])
            ->orderByDesc('tanggal')
            ->orderByDesc('id');

        if ($kode !== '') {
            $q->where('kode_pajak', $kode);
        }
        if ($channel === '2') {
            $q->whereIn('pembayaran', ['2', 'BANK', 'bank', 'Bank']);
        } elseif ($channel === '1') {
            $q->whereIn('pembayaran', ['1', 'BKP', 'bkp', 'LOKET', 'loket']);
        }

        $items = $q->limit(500)->get();
        $total = 0.0;
        $rows = [];
        foreach ($items as $r) {
            $setoran = (float) $r->total_setoran;
            $total += $setoran;
            $rows[] = [
                $r->no_sspd,
                $r->tanggal,
                $r->npwpd,
                $r->nama_perusahaan,
                $r->kode_pajak,
                in_array(strtoupper((string) $r->pembayaran), ['2', 'BANK'], true) ? 'Bank H2H' : 'Loket / BKP',
                (float) $r->ketetapan,
                (float) $r->denda,
                $setoran,
            ];
        }

        return [
            'columns' => ['No. SSPD', 'Tanggal', 'NPWPD', 'Wajib Pajak', 'Jenis', 'Kanal', 'Pokok (Rp)', 'Denda (Rp)', 'Total Setoran (Rp)'],
            'rows' => $rows,
            'summary' => ['Jumlah Transaksi' => count($rows), 'Total Realisasi' => $total],
        ];
    }

    private function targetRealisasi(int $tahun): array
    {
        $targets = TargetPajak::select(['jenis_pajak', 'nama_pajak', 'tahun', 'target'])->where('tahun', $tahun)->get();
        if ($targets->isEmpty()) {
            $latest = TargetPajak::whereNotNull('tahun')->where('tahun', '>', 0)->max('tahun');
            $targets = $latest
                ? TargetPajak::select(['jenis_pajak', 'nama_pajak', 'tahun', 'target'])->where('tahun', $latest)->get()
                : TargetPajak::select(['jenis_pajak', 'nama_pajak', 'tahun', 'target'])->limit(30)->get();
        }
        $realByKode = DB::table('sspd')
            ->selectRaw('UPPER(kode_pajak) as kode, SUM(total_setoran) as total')
            ->whereNotNull('kode_pajak')
            ->groupBy(DB::raw('UPPER(kode_pajak)'))
            ->pluck('total', 'kode');

        $rows = [];
        $sumTarget = 0;
        $sumReal = 0;
        foreach ($targets as $t) {
            $k = strtoupper((string) $t->jenis_pajak);
            $tgt = (float) $t->target;
            $real = (float) ($realByKode[$k] ?? 0);
            $pct = $tgt > 0 ? round(($real / $tgt) * 100, 2) : 0;
            $sumTarget += $tgt;
            $sumReal += $real;
            $rows[] = [$k, $t->nama_pajak, $t->tahun, $tgt, $real, max(0, $tgt - $real), $pct . '%'];
        }

        return [
            'columns' => ['Kode', 'Nama Pajak', 'Tahun', 'Target APBD (Rp)', 'Realisasi (Rp)', 'Sisa Target (Rp)', 'Capaian'],
            'rows' => $rows,
            'summary' => ['Total Target' => $sumTarget, 'Total Realisasi' => $sumReal],
        ];
    }

    private function ketetapanSkpd(string $from, string $to, string $kode, string $status): array
    {
        $q = DB::table('skpd')
            ->select(['no_skpd', 'tgl', 'tgl_jth_tempo', 'id_billing', 'npwpd', 'nama', 'kode_sptpd', 'jumlah', 'status'])
            ->whereBetween('tgl', [$from, $to])
            ->orderByDesc('id');

        if ($kode !== '') {
            $q->where('kode_sptpd', $kode);
        }
        if (in_array($status, ['0', '1'], true)) {
            $q->where('status', (int) $status);
        }

        $items = $q->limit(500)->get();
        $total = 0.0;
        $rows = [];
        foreach ($items as $s) {
            $jml = (float) $s->jumlah;
            $total += $jml;
            $rows[] = [
                $s->no_skpd,
                $s->tgl,
                $s->tgl_jth_tempo,
                (string) $s->id_billing,
                $s->npwpd,
                $s->nama,
                $s->kode_sptpd,
                $jml,
                (int) $s->status === 1 ? 'Lunas' : 'Belum Bayar',
            ];
        }

        return [
            'columns' => ['No. SKPD', 'Tgl Terbit', 'Jatuh Tempo', 'ID Billing', 'NPWPD', 'Wajib Pajak', 'Jenis', 'Jumlah (Rp)', 'Status'],
            'rows' => $rows,
            'summary' => ['Total SKPD' => count($rows), 'Total Ketetapan' => $total],
        ];
    }

    private function tunggakanPiutang(string $kode): array
    {
        $q = DB::table('skpd')
            ->select(['no_skpd', 'npwpd', 'nama', 'kode_sptpd', 'tgl_jth_tempo', 'jumlah'])
            ->where('status', 0)
            ->orderByDesc('id');
        if ($kode !== '') {
            $q->where('kode_sptpd', $kode);
        }

        $items = $q->limit(500)->get();
        $today = Carbon::now()->startOfDay();

        $totalPokok = 0;
        $totalDenda = 0;
        $rows = [];
        foreach ($items as $s) {
            $pokok = (float) $s->jumlah;
            $validDue = $s->tgl_jth_tempo && ! str_starts_with((string) $s->tgl_jth_tempo, '0000');
            $due = $validDue ? Carbon::parse($s->tgl_jth_tempo)->startOfDay() : $today;
            $daysLate = $today->gt($due) ? $due->diffInDays($today) : 0;
            $monthsLate = $daysLate > 0 ? min(24, (int) ceil($daysLate / 30)) : 0;
            $denda = round($pokok * min(0.48, 0.02 * $monthsLate));
            $totalPokok += $pokok;
            $totalDenda += $denda;

            $rows[] = [
                $s->no_skpd,
                $s->npwpd,
                $s->nama,
                $s->kode_sptpd,
                $s->tgl_jth_tempo,
                $daysLate . ' hari',
                $pokok,
                $denda,
                $pokok + $denda,
            ];
        }

        return [
            'columns' => ['No. SKPD', 'NPWPD', 'Wajib Pajak', 'Jenis', 'Jatuh Tempo', 'Terlambat', 'Pokok (Rp)', 'Est. Denda (Rp)', 'Total Piutang (Rp)'],
            'rows' => $rows,
            'summary' => ['Total Pokok Piutang' => $totalPokok, 'Estimasi Denda' => $totalDenda],
        ];
    }

    private function daftarWp(string $q): array
    {
        $q = trim($q);
        $query = DB::table('identitas_perusahaan')
            ->select(['npwpd_perusahaan', 'nama_perusahaan', 'nama_pemilik', 'alamat_perusahaan', 'kecamatan', 'telp', 'status_aktip'])
            ->orderByDesc('id');

        if ($q !== '') {
            $looksLikeCode = (bool) preg_match('/^[0-9A-Za-z.\-]+$/', $q) && preg_match('/\d/', $q);
            $query->where(function ($w) use ($q, $looksLikeCode) {
                $w->where('npwpd_perusahaan', 'like', $looksLikeCode ? "{$q}%" : "%{$q}%")
                    ->orWhere('nama_perusahaan', 'like', "%{$q}%");
            });
        }

        $items = $query->limit(500)->get();
        $rows = [];
        foreach ($items as $w) {
            $rows[] = [
                $w->npwpd_perusahaan,
                $w->nama_perusahaan,
                $w->nama_pemilik ?? '-',
                $w->alamat_perusahaan,
                $w->kecamatan,
                $w->telp ?? '-',
                $w->status_aktip ?: 'AKTIF',
            ];
        }

        return [
            'columns' => ['NPWPD', 'Nama Usaha / Perusahaan', 'Nama Pemilik', 'Alamat', 'Kecamatan', 'Telepon', 'Status'],
            'rows' => $rows,
            'summary' => ['Jumlah WP Ditampilkan' => count($rows)],
        ];
    }

    private function rekonBank(string $from, string $to): array
    {
        // Single SARGable grouped query across pembayaran channels
        $channelRows = DB::table('sspd')
            ->selectRaw('pembayaran, SUM(total_setoran) as total')
            ->whereBetween('tanggal', [$from, $to])
            ->whereIn('pembayaran', ['1', '2', 'BKP', 'bkp', 'LOKET', 'loket', 'BANK', 'bank', 'Bank'])
            ->groupBy('pembayaran')
            ->get();

        $loket = 0.0;
        $bank = 0.0;
        foreach ($channelRows as $cr) {
            if (in_array(strtoupper((string) $cr->pembayaran), ['2', 'BANK'], true)) {
                $bank += (float) $cr->total;
            } else {
                $loket += (float) $cr->total;
            }
        }

        $stsItems = DB::table('hsts')
            ->select(['nosts', 'tglsts', 'bank', 'norek', 'jumlah'])
            ->whereBetween('tglsts', [$from, $to])
            ->orderByDesc('tglsts')
            ->limit(500)
            ->get();

        $stsSum = 0.0;
        $rows = [];
        foreach ($stsItems as $h) {
            $val = (float) $h->jumlah;
            $stsSum += $val;
            $rows[] = [$h->nosts, $h->tglsts, $h->bank, $h->norek, $val];
        }

        return [
            'columns' => ['No. STS', 'Tanggal STS', 'Bank', 'No. Rekening Kasda', 'Jumlah Disetor (Rp)'],
            'rows' => $rows,
            'summary' => [
                'SSPD Loket' => $loket,
                'SSPD Bank H2H' => $bank,
                'Total Disetor STS' => $stsSum,
            ],
        ];
    }

    private function suratTeguran(string $from, string $to): array
    {
        $teg = DB::table('surat_tegur2')->select(['no_teguran', 'tgl_surat', 'no_skpd', 'npwpd', 'total'])
            ->whereBetween('tgl_surat', [$from, $to])->orderByDesc('id_surat_tegur')->limit(200)->get();
        $stpd = DB::table('stpd')->select(['no_stpd', 'tanggal', 'no_skpd', 'npwpd', 'jumlah'])
            ->whereBetween('tanggal', [$from, $to])->orderByDesc('id')->limit(200)->get();
        $paksa = DB::table('surat_paksa')->select(['nomor', 'tanggal', 'no_sk', 'npwpd'])
            ->whereBetween('tanggal', [$from, $to])->orderByDesc('id_surat_paksa')->limit(200)->get();

        $rows = [];
        foreach ($teg as $t) {
            $rows[] = ['Teguran I', $t->no_teguran, $t->tgl_surat, $t->no_skpd, $t->npwpd, (float) $t->total];
        }
        foreach ($stpd as $s) {
            $rows[] = ['STPD', $s->no_stpd, $s->tanggal, $s->no_skpd, $s->npwpd, (float) $s->jumlah];
        }
        foreach ($paksa as $p) {
            $rows[] = ['Surat Paksa', $p->nomor, $p->tanggal, $p->no_sk, $p->npwpd ?? '-', 0];
        }

        return [
            'columns' => ['Jenis Tindakan', 'Nomor Surat', 'Tanggal', 'Ref. SKPD', 'NPWPD', 'Nilai Tagihan (Rp)'],
            'rows' => $rows,
            'summary' => [
                'Teguran I' => $teg->count(),
                'STPD' => $stpd->count(),
                'Surat Paksa' => $paksa->count(),
            ],
        ];
    }

    private function retribusi(string $from, string $to): array
    {
        $items = DB::table('ssrd')
            ->select(['no_ssrd', 'tanggal', 'nomor', 'npwpd', 'nama_perusahaan', 'ketetapan', 'denda', 'total_setoran'])
            ->whereBetween('tanggal', [$from, $to])
            ->orderByDesc('tanggal')
            ->limit(500)
            ->get();

        $total = 0.0;
        $rows = [];
        foreach ($items as $r) {
            $val = (float) $r->total_setoran;
            $total += $val;
            $rows[] = [
                $r->no_ssrd,
                $r->tanggal,
                $r->nomor,
                $r->npwpd,
                $r->nama_perusahaan,
                (float) $r->ketetapan,
                (float) $r->denda,
                $val,
            ];
        }

        return [
            'columns' => ['No. SSRD', 'Tanggal', 'No. SKRD', 'NPWPD', 'Wajib Retribusi', 'Ketetapan (Rp)', 'Denda (Rp)', 'Total Setoran (Rp)'],
            'rows' => $rows,
            'summary' => ['Jumlah SSRD' => count($rows), 'Total Retribusi' => $total],
        ];
    }
}
