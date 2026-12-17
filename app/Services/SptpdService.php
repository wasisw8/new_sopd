<?php

namespace App\Services;

use App\Models\MasterRekening;
use App\Models\Sptpd;
use App\Models\SptpdChild;
use App\Models\SptpdGaliancDetail;
use App\Models\SptpdReklameDetail;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class SptpdService
{
    public function __construct(
        private readonly SopdNumberingService $numbering
    ) {
    }

    public function listAll(?string $kode = null, ?string $search = null, int $perPage = 15): LengthAwarePaginator
    {
        $query = Sptpd::with('perusahaan')->orderByDesc('created')->orderByDesc('no_sptpd');

        if ($kode && SptpdRegistry::exists($kode)) {
            $kodeUpper = strtoupper($kode);
            $query->where(function ($w) use ($kodeUpper) {
                $w->where('no_sptpd', 'like', "%/{$kodeUpper}/%")
                    ->orWhere('no_sptpd', 'like', "%.{$kodeUpper}.%");
            });
        }

        if ($search) {
            $looksCode = (bool) preg_match('/^[0-9A-Za-z.\-\/]+$/', $search) && preg_match('/\d/', $search);
            $codeLike = $looksCode ? "{$search}%" : "%{$search}%";
            $query->where(function ($q) use ($search, $codeLike) {
                $q->where('no_sptpd', 'like', $codeLike)
                    ->orWhere('npwpd', 'like', $codeLike)
                    ->orWhereHas('perusahaan', fn ($pq) => $pq->where('nama_perusahaan', 'like', "%{$search}%"));
            });
        }

        return $query->paginate($perPage)->withQueryString();
    }

    public function listByKode(string $kode, ?string $search = null, int $perPage = 15): LengthAwarePaginator
    {
        $meta = SptpdRegistry::get($kode);
        /** @var Model $model */
        $model = new $meta['model']();
        $companyCol = $meta['company_col'];

        $query = $model->newQuery()->orderByDesc('id');
        if ($search) {
            $query->where(function ($q) use ($search, $companyCol) {
                $q->where('no_sptpd', 'like', "%{$search}%")
                    ->orWhere('npwpd', 'like', "%{$search}%")
                    ->orWhere($companyCol, 'like', "%{$search}%");
            });
        }

        return $query->paginate($perPage)->withQueryString();
    }

    public function findById(string $kode, int $id): Model
    {
        $meta = SptpdRegistry::get($kode);
        /** @var class-string<Model> $modelClass */
        $modelClass = $meta['model'];

        return $modelClass::findOrFail($id);
    }

    public function calculate(string $kode, array $data): array
    {
        $meta = SptpdRegistry::get($kode);
        $tarif = isset($data['tarif']) && is_numeric($data['tarif'])
            ? (float) $data['tarif']
            : (float) $meta['default_tarif'];

        $omset = (float) ($data['omset'] ?? 0);

        switch (strtoupper($kode)) {
            case 'REK':
                $panjang = (float) ($data['panjang'] ?? 0);
                $lebar = (float) ($data['lebar'] ?? 0);
                $luas = $panjang > 0 && $lebar > 0 ? round($panjang * $lebar, 2) : (float) ($data['luas'] ?? 1);
                $sisi = max(1, (int) ($data['sisi'] ?? 1));
                $unit = max(1, (int) ($data['unit'] ?? 1));
                $nsl = max(1.0, (float) ($data['nsl'] ?? 1));
                $tarifDasar = (float) ($data['tarif_satuan'] ?? 0);
                if ($omset <= 0 && $tarifDasar > 0) {
                    $omset = round($luas * $sisi * $unit * $tarifDasar * $nsl);
                }
                $jmlBayar = isset($data['jml_bayar']) && (float) $data['jml_bayar'] > 0
                    ? round((float) $data['jml_bayar'])
                    : round($omset * ($tarif / 100));
                return [
                    'omset' => (int) round($omset),
                    'tarif' => $tarif,
                    'jml_bayar' => (int) $jmlBayar,
                    'luas' => $luas,
                    'sisi' => $sisi,
                    'unit' => $unit,
                    'nsl' => $nsl,
                ];

            case 'GAL':
                $volume = (float) ($data['volume'] ?? 0);
                $hargaPasar = (float) ($data['harga_pasar'] ?? 0);
                if ($omset <= 0 && $volume > 0 && $hargaPasar > 0) {
                    $omset = round($volume * $hargaPasar);
                }
                $jmlBayar = round($omset * ($tarif / 100));
                $tarifMinerba = (float) ($data['tarif_minerba'] ?? 0);
                $jumlahMinerba = $tarifMinerba > 0 ? round($omset * ($tarifMinerba / 100)) : 0;
                return [
                    'omset' => (int) round($omset),
                    'tarif' => $tarif,
                    'jml_bayar' => (int) $jmlBayar,
                    'tarif_minerba' => $tarifMinerba,
                    'jumlah_minerba' => (int) $jumlahMinerba,
                ];

            case 'LIS':
                $pemakaian = (float) ($data['pemakaian'] ?? 0);
                $tarifKwh = (float) ($data['tarif_kwh'] ?? 0);
                if ($omset <= 0 && $pemakaian > 0 && $tarifKwh > 0) {
                    $omset = round($pemakaian * $tarifKwh);
                }
                break;

            case 'AIR':
                $volume = (float) ($data['volume'] ?? 0);
                $hargaDasar = (float) ($data['harga_dasar'] ?? 0);
                if ($omset <= 0 && $volume > 0 && $hargaDasar > 0) {
                    $omset = round($volume * $hargaDasar);
                }
                break;

            case 'WLT':
                $vol = (float) ($data['vol'] ?? 0);
                $hargaJual = (float) ($data['harga_jual'] ?? 0);
                if ($omset <= 0 && $vol > 0 && $hargaJual > 0) {
                    $omset = round($vol * $hargaJual);
                }
                break;
        }

        $jmlBayar = isset($data['jml_bayar']) && (float) $data['jml_bayar'] > 0 && empty($data['auto_calculate'])
            ? round((float) $data['jml_bayar'])
            : round($omset * ($tarif / 100));

        return [
            'omset' => (int) round($omset),
            'tarif' => $tarif,
            'jml_bayar' => (int) $jmlBayar,
        ];
    }

    public function create(string $kode, array $data, string $actor): Model
    {
        $kode = strtoupper($kode);
        $meta = SptpdRegistry::get($kode);

        return DB::transaction(function () use ($kode, $meta, $data, $actor) {
            $m1 = Carbon::parse($data['masa_pajak1']);
            $m2 = Carbon::parse($data['masa_pajak2']);
            $tglDiterima = ! empty($data['tgl_diterima']) ? Carbon::parse($data['tgl_diterima']) : Carbon::now();
            $tahun = (int) ($data['tahun_pajak'] ?? $m1->year);

            $noSptpd = $this->numbering->generateNoSptpd($kode, $tahun);
            $idBilling = $this->numbering->generateIdBilling($kode, $tahun);
            $calc = $this->calculate($kode, $data);

            $kdRek = $data['kd_rek'] ?? $meta['default_rek'];
            $rekModel = MasterRekening::where('kd_rek', $kdRek)->first();
            $nmRek = $rekModel?->nm_rek ?? $meta['label'];
            if (! isset($data['tarif']) && $rekModel?->tarif_pajak) {
                $calc['tarif'] = (float) $rekModel->tarif_pajak;
                $calc['jml_bayar'] = (int) round($calc['omset'] * ($calc['tarif'] / 100));
            }

            $sptpd = Sptpd::create([
                'no_sptpd' => $noSptpd,
                'masa_pajak1' => $m1->format('m'),
                'masa_pajak2' => $m2->format('m'),
                'tahun' => $m1->year,
                'tahun2' => $m2->year,
                'jumlah' => (string) $calc['jml_bayar'],
                'npwpd' => $data['npwpd'],
                'author' => $actor,
                'status' => 0,
                'tanggal' => $tglDiterima->toDateString(),
                'masa_pajak_1' => $m1->toDateString(),
                'masa_pajak_2' => $m2->toDateString(),
                'id_billing' => $idBilling,
            ]);

            SptpdChild::create([
                'no_sptpd' => $noSptpd,
                'kd_rek' => $kdRek,
                'nm_rek' => $nmRek,
                'dp' => $calc['omset'],
                'tarif' => (int) round($calc['tarif']),
                'jumlah' => $calc['jml_bayar'],
            ]);

            $payload = $this->buildSpecificPayload($kode, $meta, $data, $calc, $noSptpd, $m1, $m2, $tglDiterima, $tahun, $kdRek, $actor);

            /** @var class-string<Model> $modelClass */
            $modelClass = $meta['model'];
            $record = $modelClass::create($payload);

            if ($kode === 'REK') {
                SptpdReklameDetail::create([
                    'no_sptpd' => $noSptpd,
                    'kd_rek' => $kdRek,
                    'nm_rek' => $nmRek,
                    'tema' => $data['judul'] ?? 'Reklame',
                    'lokasi' => $data['lokasi'] ?? $data['alamat'] ?? '',
                    'panjang' => $data['panjang'] ?? 1,
                    'lebar' => $data['lebar'] ?? 1,
                    'sisi' => $calc['sisi'] ?? 1,
                    'luas' => $calc['luas'] ?? 1,
                    'unit' => $calc['unit'] ?? 1,
                    'ketetapan' => $calc['jml_bayar'],
                    'ms_pajak1' => $m1->toDateString(),
                    'ms_pajak2' => $m2->toDateString(),
                ]);
            } elseif ($kode === 'GAL') {
                SptpdGaliancDetail::create([
                    'sptpd' => $noSptpd,
                    'kd_rek' => $kdRek,
                    'nm_rek' => $nmRek,
                    'volume' => (string) ($data['volume'] ?? '0'),
                    'harga_pasar' => (int) ($data['harga_pasar'] ?? 0),
                    'dp' => $calc['omset'],
                    'tarif' => (string) $calc['tarif'],
                    'jumlah' => $calc['jml_bayar'],
                    'tarif_minerba' => (string) ($calc['tarif_minerba'] ?? 0),
                    'jumlah_minerba' => $calc['jumlah_minerba'] ?? 0,
                ]);
            }

            SopdCache::flushAnalytics();

            return $record;
        });
    }

    public function update(string $kode, int $id, array $data, string $actor): Model
    {
        $kode = strtoupper($kode);
        $meta = SptpdRegistry::get($kode);

        return DB::transaction(function () use ($kode, $meta, $id, $data, $actor) {
            $record = $this->findById($kode, $id);
            $noSptpd = $record->no_sptpd;
            $m1 = Carbon::parse($data['masa_pajak1']);
            $m2 = Carbon::parse($data['masa_pajak2']);
            $tglDiterima = ! empty($data['tgl_diterima']) ? Carbon::parse($data['tgl_diterima']) : Carbon::now();
            $tahun = (int) ($data['tahun_pajak'] ?? $m1->year);
            $calc = $this->calculate($kode, $data);

            $kdRek = $data['kd_rek'] ?? $meta['default_rek'];
            $rekModel = MasterRekening::where('kd_rek', $kdRek)->first();
            $nmRek = $rekModel?->nm_rek ?? $meta['label'];

            Sptpd::where('no_sptpd', $noSptpd)->update([
                'masa_pajak1' => $m1->format('m'),
                'masa_pajak2' => $m2->format('m'),
                'tahun' => $m1->year,
                'tahun2' => $m2->year,
                'jumlah' => (string) $calc['jml_bayar'],
                'npwpd' => $data['npwpd'],
                'tanggal' => $tglDiterima->toDateString(),
                'masa_pajak_1' => $m1->toDateString(),
                'masa_pajak_2' => $m2->toDateString(),
            ]);

            SptpdChild::where('no_sptpd', $noSptpd)->delete();
            SptpdChild::create([
                'no_sptpd' => $noSptpd,
                'kd_rek' => $kdRek,
                'nm_rek' => $nmRek,
                'dp' => $calc['omset'],
                'tarif' => (int) round($calc['tarif']),
                'jumlah' => $calc['jml_bayar'],
            ]);

            $payload = $this->buildSpecificPayload($kode, $meta, $data, $calc, $noSptpd, $m1, $m2, $tglDiterima, $tahun, $kdRek, $actor);
            unset($payload['no_sptpd']);
            $record->update($payload);

            return $record->fresh();
        });
    }

    public function delete(string $kode, int $id): void
    {
        $kode = strtoupper($kode);
        DB::transaction(function () use ($kode, $id) {
            $record = $this->findById($kode, $id);
            $noSptpd = $record->no_sptpd;

            if ($noSptpd) {
                SptpdChild::where('no_sptpd', $noSptpd)->delete();
                SptpdReklameDetail::where('no_sptpd', $noSptpd)->delete();
                SptpdGaliancDetail::where('sptpd', $noSptpd)->delete();
                Sptpd::where('no_sptpd', $noSptpd)->delete();
            }

            $record->delete();
            SopdCache::flushAnalytics();
        });
    }

    public function getDetailForNota(string $noSptpd): array
    {
        $sptpd = Sptpd::with(['children', 'perusahaan.pemilik'])->findOrFail($noSptpd);
        $kode = SptpdRegistry::detectKodeFromNoSptpd($noSptpd);
        $child = $sptpd->children->first();

        return [
            'no_sptpd' => $sptpd->no_sptpd,
            'kode_sptpd' => $kode,
            'npwpd' => $sptpd->npwpd,
            'nama_perusahaan' => $sptpd->perusahaan?->nama_perusahaan ?? '',
            'alamat_perusahaan' => $sptpd->perusahaan?->alamat_perusahaan ?? '',
            'nama_pemilik' => $sptpd->perusahaan?->nama_pemilik ?? '',
            'alamat_pemilik' => $sptpd->perusahaan?->alamat_pemilik ?? '',
            'masa_pajak1' => $sptpd->masa_pajak1,
            'masa_pajak2' => $sptpd->masa_pajak2,
            'masa_pajak_1' => $sptpd->masa_pajak_1,
            'masa_pajak_2' => $sptpd->masa_pajak_2,
            'tahun' => $sptpd->tahun,
            'kd_rek' => $child?->kd_rek ?? SptpdRegistry::get($kode)['default_rek'],
            'nm_rek' => $child?->nm_rek ?? SptpdRegistry::get($kode)['label'],
            'dp' => (float) ($child?->dp ?? 0),
            'tarif' => (float) ($child?->tarif ?? SptpdRegistry::get($kode)['default_tarif']),
            'jumlah' => (float) ($child?->jumlah ?? $sptpd->jumlah ?? 0),
        ];
    }

    private function buildSpecificPayload(
        string $kode,
        array $meta,
        array $data,
        array $calc,
        string $noSptpd,
        Carbon $m1,
        Carbon $m2,
        Carbon $tglDiterima,
        int $tahun,
        string $kdRek,
        string $actor
    ): array {
        $base = [
            'no_sptpd' => $noSptpd,
            'npwpd' => $data['npwpd'],
            $meta['company_col'] => $data['nama_perusahaan'] ?? '',
            'alamat' => $data['alamat'] ?? '',
            'cara_hitung' => (int) ($data['cara_hitung'] ?? 1),
            'tgl_diterima' => $tglDiterima->toDateString(),
            'masa_pajak1' => $m1->toDateString(),
            'masa_pajak2' => $m2->toDateString(),
            'jml_bayar' => $calc['jml_bayar'],
            $meta['author_col'] => $actor,
            'status' => 0,
        ];

        if ($meta['rekening_col']) {
            $base[$meta['rekening_col']] = $kdRek;
        }
        if ($meta['year_col']) {
            $base[$meta['year_col']] = $meta['year_col'] === 'thn_pajak' ? (string) $tahun : $tahun;
        }

        return match ($kode) {
            'HTL' => array_merge($base, [
                'omset' => $calc['omset'],
                'petugas' => $actor,
                'kls_kamar' => $data['kls_kamar'] ?? null,
                'jml_kamar' => $data['jml_kamar'] ?? null,
                'tarif_kamar' => $data['tarif_kamar'] ?? null,
                'ket_insidentil' => $data['ket_insidentil'] ?? null,
                'tgl_tempo' => $tglDiterima->copy()->addDays(30)->toDateString(),
            ]),
            'RES' => array_merge($base, [
                'omset' => $calc['omset'],
                'petugas' => $actor,
                'meja' => $data['meja'] ?? null,
                'kursi' => $data['kursi'] ?? null,
                'jml_pengunjung' => $data['jml_pengunjung'] ?? null,
                'ket_insidentil' => $data['ket_insidentil'] ?? null,
                'tgl_tempo' => $tglDiterima->copy()->addDays(30)->toDateString(),
            ]),
            'REK' => array_merge($base, [
                'judul' => $data['judul'] ?? null,
                'sifat_reklame' => $data['sifat_reklame'] ?? 'Permanen',
                'waktu_pasang' => $data['waktu_pasang'] ?? 'Tahunan',
                'selama' => $data['selama'] ?? 1,
                'luas' => (int) round($calc['luas'] ?? 1),
                'sisi' => $calc['sisi'] ?? 1,
                'unit' => $calc['unit'] ?? 1,
                'nsl' => $calc['nsl'] ?? 1,
                'nilai_pajak' => $calc['jml_bayar'],
                'ketetapan' => $calc['jml_bayar'],
                'bulan1' => $m1->format('m'),
                'bulan2' => $m2->format('m'),
            ]),
            'HIB' => array_merge($base, [
                'omset' => $calc['omset'],
                'tarif' => (int) round($calc['tarif']),
                'petugas_input' => $actor,
                'jml_biasa' => $data['jml_biasa'] ?? null,
                'jml_libur' => $data['jml_libur'] ?? null,
                'jml_ruangan' => $data['jml_ruangan'] ?? null,
                'ket_insidentil' => $data['ket_insidentil'] ?? null,
            ]),
            'LIS' => array_merge($base, [
                'omset' => $calc['omset'],
                'asal_listrik' => $data['asal_listrik'] ?? 'PLN',
                'daya_listrik' => $data['daya_listrik'] ?? null,
                'tarif_kwh' => $data['tarif_kwh'] ?? null,
                'pemakaian' => $data['pemakaian'] ?? null,
                'tarif_pajak1' => $calc['tarif'],
                'pajak_terutang1' => $calc['jml_bayar'],
                'petugas_input' => $actor,
                'tgl_tempo' => $tglDiterima->copy()->addDays(30)->toDateString(),
            ]),
            'GAL' => array_merge($base, [
                'omset' => $calc['omset'],
                'tarif' => $calc['tarif'],
                'tarif_minerba' => $calc['tarif_minerba'] ?? 0,
                'jumlah_minerba' => $calc['jumlah_minerba'] ?? 0,
                'kecamatan' => $data['kecamatan'] ?? null,
                'petugas_input' => $actor,
                'tgl_tempo' => $tglDiterima->copy()->addDays(30)->toDateString(),
            ]),
            'WLT' => array_merge($base, [
                'omset' => $calc['omset'],
                'vol' => (string) ($data['vol'] ?? ''),
                'harga_jual' => $data['harga_jual'] ?? null,
                'petugas_input' => $actor,
                'tgl_tempo' => $tglDiterima->copy()->addDays(30)->toDateString(),
            ]),
            'PKR' => array_merge($base, [
                'omset' => $calc['omset'],
                'jenis_parkir' => $data['jenis_parkir'] ?? 'Umum',
                'hrg_mobil' => $data['hrg_mobil'] ?? null,
                'hrg_motor' => $data['hrg_motor'] ?? null,
                'luas_area' => $data['luas_area'] ?? null,
                'petugas_input' => $actor,
            ]),
            'AIR' => array_merge($base, [
                'omset' => $calc['omset'],
                'rek_air' => $kdRek,
                'volume' => $data['volume'] ?? null,
                'harga_dasar' => $data['harga_dasar'] ?? null,
                'petugas_input' => $actor,
            ]),
            default => $base,
        };
    }
}
