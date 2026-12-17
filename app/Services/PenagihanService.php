<?php

namespace App\Services;

use App\Models\FiskalReklame;
use App\Models\IdentitasPerusahaan;
use App\Models\Skpd;
use App\Models\Skpdkb;
use App\Models\SkpdkbChild;
use App\Models\Skpdkbt;
use App\Models\SkpdkbtDetail;
use App\Models\Skpdlb;
use App\Models\SkpdlbDetail;
use App\Models\Skpdn;
use App\Models\Sspd;
use App\Models\Stpd;
use App\Models\StpdChild;
use App\Models\SuratPaksa;
use App\Models\SuratTegur;
use App\Models\SuratTegur2;
use App\Models\SuratTegur3;
use App\Models\SuratTegur4;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class PenagihanService
{
    public function __construct(
        private readonly SopdNumberingService $numbering
    ) {
    }

    public function calculateOverdueMonths(?string $dueDate, ?string $asOf = null): int
    {
        if (! $dueDate) {
            return 0;
        }
        $due = Carbon::parse($dueDate)->startOfDay();
        $now = $asOf ? Carbon::parse($asOf)->startOfDay() : Carbon::now()->startOfDay();
        if ($now->lte($due)) {
            return 0;
        }

        return min(24, max(1, (int) $due->diffInMonths($now) + ($now->day > $due->day ? 1 : 0)));
    }

    public function createStpd(array $data, string $actor): Stpd
    {
        return DB::transaction(function () use ($data, $actor) {
            $skpd = Skpd::with('children')->where('no_skpd', $data['no_skpd'])->firstOrFail();
            $tgl = ! empty($data['tanggal']) ? Carbon::parse($data['tanggal']) : Carbon::now();
            $tahun = (int) ($skpd->tahun ?? $tgl->year);
            $noStpd = $this->numbering->generateNoStpd($tahun);

            $pokok = (float) $skpd->jumlah;
            $months = $this->calculateOverdueMonths($skpd->tgl_jth_tempo, $tgl->toDateString());
            $dendaAuto = round($pokok * min(0.48, 0.02 * max(1, $months)));
            $jumlah = isset($data['jumlah']) && (float) $data['jumlah'] > 0
                ? (int) round((float) $data['jumlah'])
                : (int) $dendaAuto;

            $stpd = Stpd::create([
                'no_stpd' => $noStpd,
                'no_skpd' => $skpd->no_skpd,
                'npwpd' => $skpd->npwpd,
                'nama' => $skpd->nama,
                'alamat' => $skpd->alamat,
                'masa_pajak1' => $skpd->masa_pajak1,
                'masa_pajak2' => $skpd->masa_pajak2,
                'tahun' => (string) $tahun,
                'tanggal' => $tgl->toDateString(),
                'tanggal_tempo' => ! empty($data['tanggal_tempo']) ? Carbon::parse($data['tanggal_tempo'])->toDateString() : $tgl->copy()->addDays(15)->toDateString(),
                'no_kohir' => explode('/', $noStpd)[0],
                'jumlah' => $jumlah,
                'kd_sptpd' => $skpd->kode_sptpd,
                'no_sptpd' => $skpd->no_sptpd,
                'status' => 0,
                'author' => $actor,
            ]);

            $child = $skpd->children->first();
            StpdChild::create([
                'stpd' => $noStpd,
                'kd_rek' => $child?->kd_rek ?? SptpdRegistry::get($skpd->kode_sptpd ?: 'HTL')['default_rek'],
                'nm_rek' => 'Sanksi Administrasi / Tagihan ' . ($child?->nm_rek ?? $skpd->kode_sptpd),
                'dp' => (string) $pokok,
                'tarif' => (string) min(48, 2 * max(1, $months)),
                'denda' => (string) $jumlah,
                'jumlah' => (string) $jumlah,
                'ket' => $data['ket'] ?? null,
            ]);

            return $stpd->load('children');
        });
    }

    public function createKetetapanLanjutan(string $jenis, array $data, string $actor): Model
    {
        $jenis = strtolower($jenis);
        $wp = IdentitasPerusahaan::where('npwpd_perusahaan', $data['npwpd'])->first();

        return DB::transaction(function () use ($jenis, $data, $actor, $wp) {
            $tgl = ! empty($data['tgl']) ? Carbon::parse($data['tgl']) : Carbon::now();
            $tahun = (int) ($data['tahun'] ?? $tgl->year);
            $tempo = ! empty($data['tgl_tempo']) ? Carbon::parse($data['tgl_tempo']) : $tgl->copy()->addDays(30);
            $dp = (float) ($data['dasar_pengenaan'] ?? 0);
            $setoran = (float) ($data['setoran'] ?? 0);
            $kenaikan = (float) ($data['kenaikan'] ?? 0);
            $denda = (float) ($data['denda'] ?? 0);
            $bunga = (float) ($data['bunga'] ?? 0);
            $kompensasi = (float) ($data['kompensasi'] ?? 0);

            $kdRek = $data['kd_rek'] ?? SptpdRegistry::get($data['kode_sptpd'] ?? 'HTL')['default_rek'];
            $nmRek = $data['nm_rek'] ?? SptpdRegistry::get($data['kode_sptpd'] ?? 'HTL')['label'];

            switch ($jenis) {
                case 'skpdkb':
                    $no = $this->numbering->generateNoSkpdkb($tahun);
                    $jumlah = max(0, round($dp - $setoran + $kenaikan + $denda + $bunga - $kompensasi));
                    $rec = Skpdkb::create([
                        'no_skpdkb' => $no,
                        'nota_hitung' => $data['nota_hitung'] ?? null,
                        'no_sptpd' => $data['no_sptpd'] ?? null,
                        'npwpd' => $data['npwpd'],
                        'masa_pajak1' => $data['masa_pajak1'] ?? $tgl->format('m'),
                        'masa_pajak2' => $data['masa_pajak2'] ?? $tgl->format('m'),
                        'tahun' => $tahun,
                        'tgl' => $tgl->toDateString(),
                        'tgl_tempo' => $tempo->toDateString(),
                        'dasar_pengenaan' => (int) $dp,
                        'setoran' => (int) $setoran,
                        'jumlah' => $jumlah,
                        'kode_sptpd' => $data['kode_sptpd'] ?? 'HTL',
                        'status' => 0,
                        'author' => $actor,
                    ]);
                    SkpdkbChild::create([
                        'skpdkb' => $no, 'kd_rek' => $kdRek, 'nm_rek' => $nmRek,
                        'dp' => $dp, 'tarif' => (float) ($data['tarif'] ?? 10),
                        'kenaikan' => $kenaikan, 'denda' => $denda, 'kompensasi' => $kompensasi, 'bunga' => $bunga, 'jumlah' => $jumlah,
                    ]);
                    return $rec;

                case 'skpdkbt':
                    $no = $this->numbering->generateNoSkpdkbt($tahun);
                    $jumlah = max(0, round($dp - $setoran));
                    $total = max(0, round($jumlah + $kenaikan + $denda - $kompensasi));
                    $rec = Skpdkbt::create([
                        'no_skpdkbt' => $no,
                        'nota' => $data['nota_hitung'] ?? null,
                        'no_sptpd' => $data['no_sptpd'] ?? null,
                        'npwpd' => $data['npwpd'],
                        'masa_pajak1' => $data['masa_pajak1'] ?? $tgl->format('m'),
                        'masa_pajak2' => $data['masa_pajak2'] ?? $tgl->format('m'),
                        'tahun' => $tahun,
                        'tanggal' => $tgl->toDateString(),
                        'jatuh_tempo' => $tempo->toDateString(),
                        'dasar_pajak' => $dp,
                        'setoran' => $setoran,
                        'jumlah' => $jumlah,
                        'kenaikan' => $kenaikan,
                        'denda' => $denda,
                        'kompensasi' => $kompensasi,
                        'total' => $total,
                        'kode_sptpd' => $data['kode_sptpd'] ?? 'HTL',
                        'status' => 0,
                        'user_created' => $actor,
                    ]);
                    SkpdkbtDetail::create([
                        'no_skpdkbt' => $no, 'kd_rek' => $kdRek, 'nm_rek' => $nmRek,
                        'dp' => $dp, 'tarif' => (float) ($data['tarif'] ?? 10),
                        'kenaikan' => $kenaikan, 'denda' => $denda, 'kompensasi' => $kompensasi, 'bunga' => $bunga, 'jumlah' => $total,
                    ]);
                    return $rec;

                case 'skpdlb':
                    $no = $this->numbering->generateNoSkpdlb($tahun);
                    $lebih = max(0, round($setoran - $dp));
                    $rec = Skpdlb::create([
                        'no_skpdlb' => $no,
                        'no_skpd' => $data['no_skpd'] ?? null,
                        'no_sspd' => $data['no_sspd'] ?? null,
                        'npwpd' => $data['npwpd'],
                        'sk_bupati' => $data['sk_bupati'] ?? null,
                        'tgl' => $tgl->toDateString(),
                        'tgl_tempo' => $tempo->toDateString(),
                        'masa_pajak1' => $data['masa_pajak1'] ?? $tgl->format('m'),
                        'masa_pajak2' => $data['masa_pajak2'] ?? $tgl->format('m'),
                        'tahun' => $tahun,
                        'pajak_terhutang' => (int) $dp,
                        'jumlah_setoran' => (int) $setoran,
                        'setoran_wp' => (int) $setoran,
                        'jumlah_lebih' => (int) $lebih,
                        'jumlah_kurang' => 0,
                        'jumlah' => (int) $lebih,
                        'status' => 0,
                        'author' => $actor,
                    ]);
                    SkpdlbDetail::create([
                        'skpdlb' => $no, 'kd_rek' => $kdRek, 'nm_rek' => $nmRek,
                        'jumlah' => (int) $lebih, 'kenaikan' => 0, 'denda' => 0, 'bunga' => 0, 'kompensasi' => 0,
                    ]);
                    return $rec;

                case 'skpdn':
                    $no = $this->numbering->generateNoSkpdn($tahun);
                    return Skpdn::create([
                        'no_skpdn' => $no,
                        'nota_hitung' => $data['nota_hitung'] ?? null,
                        'tgl' => $tgl->toDateString(),
                        'tgl_tempo' => $tempo->toDateString(),
                        'npwpd' => $data['npwpd'] ?? $wp?->npwpd_perusahaan,
                        'kd_rek' => $kdRek,
                        'nm_rek' => $nmRek,
                        'dasar_pengenaan' => (int) $dp,
                        'pajak_terhutang' => (int) $dp,
                        'setoran' => (int) $setoran,
                        'pokok' => 0,
                        'bunga' => (int) $bunga,
                        'kenaikan' => (int) $kenaikan,
                        'kompensasi' => (int) $kompensasi,
                        'tahun' => $tahun,
                        'author' => $actor,
                    ]);

                default:
                    throw new InvalidArgumentException("Jenis ketetapan '{$jenis}' tidak dikenal.");
            }
        });
    }

    public function createTeguran(int $level, array $data, string $actor): Model
    {
        $tgl = ! empty($data['tgl_surat']) ? Carbon::parse($data['tgl_surat']) : Carbon::now();
        $tahun = (string) ($data['tahun'] ?? $tgl->year);
        $noTeguran = $this->numbering->generateNoTeguran($level, (int) $tahun);

        if ($level === 0) {
            $wp = IdentitasPerusahaan::where('npwpd_perusahaan', $data['npwpd'])->first();
            return SuratTegur::create([
                'no_teguran' => $noTeguran,
                'no_surat' => $data['no_surat'] ?? $noTeguran,
                'tgl_surat' => $tgl->toDateString(),
                'npwpd' => $data['npwpd'],
                'npwpd_pemilik' => $wp?->npwpd_pemilik,
                'tahun' => $tahun,
                'jenis_pajak' => $data['jenis_pajak'] ?? 'Pajak Daerah',
                'pemilik_pimpinan' => $data['pemilik_pimpinan'] ?? ($wp?->nama_pemilik ?? '-'),
                'author' => $actor,
                'created' => $tgl->toDateString(),
                'modified' => Carbon::now(),
            ]);
        }

        $skpd = Skpd::where('no_skpd', $data['no_skpd'])->firstOrFail();
        $jumlah = (int) round((float) ($data['jumlah'] ?? $skpd->jumlah));
        $denda = (int) round((float) ($data['denda'] ?? 0));
        $base = [
            'no_teguran' => $noTeguran,
            'tgl_surat' => $tgl->toDateString(),
            'no_skpd' => $skpd->no_skpd,
            'tgl_sk' => $skpd->tgl ?? $tgl->toDateString(),
            'dasar_setoran' => 'SKPD',
            'npwpd' => $skpd->npwpd,
            'tahun' => (string) ($skpd->tahun ?? $tahun),
            'tgl_jatuh_tempo' => $skpd->tgl_jth_tempo ?? $tgl->copy()->addDays(7)->toDateString(),
            'jumlah' => $jumlah,
            'denda' => $denda,
            'total' => $jumlah + $denda,
            'kewajiban' => $data['kewajiban'] ?? 'Harap melunasi tunggakan pajak daerah dalam waktu 7 hari sejak diterimanya surat ini.',
            'pemilik_pimpinan' => $data['pemilik_pimpinan'] ?? ($skpd->nm_pemilik ?: $skpd->nama),
            'tunggakan' => $skpd->no_skpd,
            'author' => $actor,
            'created' => $tgl->toDateString(),
            'modified' => Carbon::now(),
        ];

        return match ($level) {
            1 => SuratTegur2::create(array_merge($base, ['nomor_teguran' => $noTeguran])),
            2 => SuratTegur3::create(array_merge($base, ['no_tegur_1' => $data['no_tegur_1'] ?? '-', 'tgl_surat2' => $data['tgl_surat2'] ?? null])),
            3 => SuratTegur4::create(array_merge($base, ['no_tegur_1' => $data['no_tegur_1'] ?? '-', 'no_tegur_2' => $data['no_tegur_2'] ?? '-', 'tgl_surat2' => $data['tgl_surat2'] ?? null, 'tgl_surat3' => $data['tgl_surat3'] ?? null])),
            default => throw new InvalidArgumentException("Level teguran {$level} tidak valid."),
        };
    }

    public function createSuratPaksa(array $data, string $actor): SuratPaksa
    {
        $tgl = ! empty($data['tanggal']) ? Carbon::parse($data['tanggal']) : Carbon::now();
        $tahun = (int) ($data['tahun'] ?? $tgl->year);
        $nomor = $this->numbering->generateNoSuratPaksa($tahun);
        $skpd = Skpd::where('no_skpd', $data['no_sk'])->first();

        return SuratPaksa::create([
            'nomor' => $nomor,
            'tanggal' => $tgl->toDateString(),
            'no_surat_tegur' => $data['no_surat_tegur'],
            'tanggal_st' => ! empty($data['tanggal_st']) ? Carbon::parse($data['tanggal_st'])->toDateString() : $tgl->toDateString(),
            'no_sk' => $data['no_sk'],
            'npwpd' => $data['npwpd'] ?? $skpd?->npwpd,
            'penerima' => $data['penerima'] ?? ($skpd?->nm_pemilik ?: $skpd?->nama ?: '-'),
            'alamat_penerima' => $data['alamat_penerima'] ?? ($skpd?->alamat ?? '-'),
            'biaya_harian' => (string) ($data['biaya_harian'] ?? '50000'),
            'biaya_perjalanan' => (string) ($data['biaya_perjalanan'] ?? '100000'),
            'keterangan' => $data['keterangan'] ?? 'Penagihan paksa tunggakan pajak daerah Kabupaten Sanggau.',
            'tahun' => $tahun,
            'author' => $actor,
            'created' => Carbon::now(),
            'modified' => Carbon::now(),
        ]);
    }

    public function createFiskalReklame(array $data, string $actor): FiskalReklame
    {
        $sspd = Sspd::where('no_sspd', $data['no_sspd'])->firstOrFail();
        $noFiskal = $this->numbering->generateNoFiskal((int) date('Y'));

        return FiskalReklame::create([
            'no_sspd' => $sspd->no_sspd,
            'no_skpd' => $sspd->nomor,
            'no_fiskal' => $noFiskal,
            'jumlah' => (int) ($sspd->total_setoran ?? $sspd->setoran ?? 0),
            'tgl_bayar' => $sspd->tanggal,
            'npwpd' => $sspd->npwpd,
            'ttd' => $data['ttd'] ?? 'Wellem Suherman, S.H.',
            'author' => $actor,
        ]);
    }
}
