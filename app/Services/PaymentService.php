<?php

namespace App\Services;

use App\Models\Pembayaran;
use App\Models\Skpd;
use App\Models\Sptpd;
use App\Models\Sspd;
use App\Models\SspdDetail;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class PaymentService
{
    public function __construct(
        private readonly SopdNumberingService $numbering
    ) {
    }

    /**
     * Lookup unpaid SKPD or SPTPD by id_billing, no_skpd, no_sptpd, or npwpd.
     */
    public function lookupTagihan(string $query): array
    {
        $q = trim($query);
        if ($q === '') {
            return [];
        }

        $isBillingCode = (bool) preg_match('/^\d{10,}$/', $q);
        $looksLikeCode = (bool) preg_match('/^[0-9A-Za-z.\-\/]+$/', $q) && preg_match('/\d/', $q);

        // Fast exact-index path for H2H Bank Billing ID inquiry
        $skpdQuery = Skpd::with('children')->where('status', 0);
        if ($isBillingCode) {
            $skpdQuery->where('id_billing', $q);
        } else {
            $skpdQuery->where(function ($w) use ($q, $looksLikeCode) {
                $prefix = $looksLikeCode ? "{$q}%" : "%{$q}%";
                $w->where('no_skpd', 'like', $prefix)
                    ->orWhere('no_sptpd', 'like', $prefix)
                    ->orWhere('npwpd', 'like', $prefix)
                    ->orWhere('nama', 'like', "%{$q}%")
                    ->orWhere('id_billing', $q);
            });
        }

        $skpds = $skpdQuery
            ->orderByDesc('id')
            ->limit(15)
            ->get()
            ->map(function (Skpd $s) {
                $child = $s->children->first();
                return [
                    'source' => 'SKPD',
                    'dasar_setoran' => 1,
                    'nomor' => $s->no_skpd,
                    'no_sptpd' => $s->no_sptpd,
                    'nota_hitung' => $s->nota_hitung,
                    'id_billing' => (string) $s->id_billing,
                    'npwpd' => $s->npwpd,
                    'nama_perusahaan' => $s->nama,
                    'alamat_perusahaan' => $s->alamat,
                    'nama_pemilik' => $s->nm_pemilik,
                    'alamat_pemilik' => $s->alamat_pemilik,
                    'masa_pajak1' => $s->masa_pajak1,
                    'masa_pajak2' => $s->masa_pajak2,
                    'masa_pajak_1' => $s->masa_pajak_1,
                    'masa_pajak_2' => $s->masa_pajak_2,
                    'tahun_pajak' => (int) $s->tahun,
                    'kode_pajak' => $s->kode_sptpd,
                    'ketetapan' => (int) round((float) $s->jumlah),
                    'denda' => (int) round((float) ($child?->denda ?? 0)),
                    'kd_rek' => $child?->kd_rek ?? SptpdRegistry::get($s->kode_sptpd ?: 'HTL')['default_rek'],
                    'nm_rek' => $child?->nm_rek ?? SptpdRegistry::get($s->kode_sptpd ?: 'HTL')['label'],
                    'dp' => (float) ($child?->dp ?? 0),
                    'tarif' => (float) ($child?->tarif ?? 10),
                    'status' => (int) $s->status,
                ];
            });

        if ($skpds->isNotEmpty()) {
            return $skpds->values()->all();
        }

        // Fallback to direct self-assessment SPTPD if no SKPD issued yet
        $sptpdQuery = Sptpd::with(['children', 'perusahaan'])->where('status', 0);
        if ($isBillingCode) {
            $sptpdQuery->where('id_billing', $q);
        } else {
            $sptpdQuery->where(function ($w) use ($q, $looksLikeCode) {
                $prefix = $looksLikeCode ? "{$q}%" : "%{$q}%";
                $w->where('no_sptpd', 'like', $prefix)
                    ->orWhere('npwpd', 'like', $prefix)
                    ->orWhere('id_billing', $q);
            });
        }

        $sptpds = $sptpdQuery
            ->limit(15)
            ->get()
            ->map(function (Sptpd $sp) {
                $kode = SptpdRegistry::detectKodeFromNoSptpd($sp->no_sptpd);
                $child = $sp->children->first();
                return [
                    'source' => 'SPTPD',
                    'dasar_setoran' => 1,
                    'nomor' => $sp->no_sptpd,
                    'no_sptpd' => $sp->no_sptpd,
                    'nota_hitung' => null,
                    'id_billing' => (string) $sp->id_billing,
                    'npwpd' => $sp->npwpd,
                    'nama_perusahaan' => $sp->perusahaan?->nama_perusahaan ?? '',
                    'alamat_perusahaan' => $sp->perusahaan?->alamat_perusahaan ?? '',
                    'nama_pemilik' => $sp->perusahaan?->nama_pemilik ?? '',
                    'alamat_pemilik' => $sp->perusahaan?->alamat_pemilik ?? '',
                    'masa_pajak1' => $sp->masa_pajak1,
                    'masa_pajak2' => $sp->masa_pajak2,
                    'masa_pajak_1' => $sp->masa_pajak_1,
                    'masa_pajak_2' => $sp->masa_pajak_2,
                    'tahun_pajak' => (int) $sp->tahun,
                    'kode_pajak' => $kode,
                    'ketetapan' => (int) round((float) $sp->jumlah),
                    'denda' => 0,
                    'kd_rek' => $child?->kd_rek ?? SptpdRegistry::get($kode)['default_rek'],
                    'nm_rek' => $child?->nm_rek ?? SptpdRegistry::get($kode)['label'],
                    'dp' => (float) ($child?->dp ?? 0),
                    'tarif' => (float) ($child?->tarif ?? 10),
                    'status' => (int) $sp->status,
                ];
            });

        return $sptpds->values()->all();
    }

    public function recordSspd(array $data, string $actor): Sspd
    {
        return DB::transaction(function () use ($data, $actor) {
            $nomor = trim((string) ($data['nomor'] ?? ''));
            if ($nomor === '') {
                throw new InvalidArgumentException('Nomor SKPD atau SPTPD wajib diisi.');
            }

            $skpd = Skpd::with('children')->where('no_skpd', $nomor)->first();
            $sptpd = null;
            if (! $skpd) {
                $sptpd = Sptpd::with(['children', 'perusahaan'])->where('no_sptpd', $nomor)->first();
            }

            if ($skpd && (int) $skpd->status === 1) {
                throw new InvalidArgumentException("Tagihan {$nomor} sudah berstatus LUNAS.");
            }

            $tgl = ! empty($data['tanggal']) ? Carbon::parse($data['tanggal']) : Carbon::now();
            $tahun = (int) ($data['tahun_pajak'] ?? $skpd?->tahun ?? $sptpd?->tahun ?? $tgl->year);
            $noSspd = $this->numbering->generateNoSspd($tahun);

            $ketetapan = (int) round((float) ($data['ketetapan'] ?? $skpd?->jumlah ?? $sptpd?->jumlah ?? 0));
            $denda = (int) round((float) ($data['denda'] ?? 0));
            $totalSetoran = $ketetapan + $denda;
            $setoran = isset($data['setoran']) && (int) $data['setoran'] > 0
                ? (int) round((float) $data['setoran'])
                : $totalSetoran;

            $kodePajak = $data['kode_pajak']
                ?? $skpd?->kode_sptpd
                ?? ($sptpd ? SptpdRegistry::detectKodeFromNoSptpd($sptpd->no_sptpd) : 'HTL');

            $sspd = Sspd::create([
                'no_sspd' => $noSspd,
                'dasar_setoran' => (int) ($data['dasar_setoran'] ?? 1),
                'pembayaran' => (string) ($data['pembayaran'] ?? '1'),
                'tanggal' => $tgl->toDateString(),
                'nomor' => $nomor,
                'npwpd' => $data['npwpd'] ?? $skpd?->npwpd ?? $sptpd?->npwpd,
                'nama_perusahaan' => $data['nama_perusahaan'] ?? $skpd?->nama ?? $sptpd?->perusahaan?->nama_perusahaan,
                'alamat_perusahaan' => $data['alamat_perusahaan'] ?? $skpd?->alamat ?? $sptpd?->perusahaan?->alamat_perusahaan,
                'nama_pemilik' => $data['nama_pemilik'] ?? $skpd?->nm_pemilik ?? $sptpd?->perusahaan?->nama_pemilik,
                'alamat_pemilik' => $data['alamat_pemilik'] ?? $skpd?->alamat_pemilik ?? $sptpd?->perusahaan?->alamat_pemilik,
                'masa_pajak1' => $data['masa_pajak1'] ?? $skpd?->masa_pajak1 ?? $sptpd?->masa_pajak1,
                'masa_pajak2' => $data['masa_pajak2'] ?? $skpd?->masa_pajak2 ?? $sptpd?->masa_pajak2,
                'tahun_pajak' => $tahun,
                'keterangan' => $data['keterangan'] ?? null,
                'ketetapan' => $ketetapan,
                'total_setoran' => $totalSetoran,
                'setoran' => $setoran,
                'persen' => $ketetapan > 0 ? (int) round(($denda / $ketetapan) * 100) : 0,
                'user_created' => $actor,
                'nota_hitung' => $data['nota_hitung'] ?? $skpd?->nota_hitung,
                'status' => 1,
                'no_transaksi' => $data['no_transaksi'] ?? null,
                'kode_bank' => $data['kode_bank'] ?? null,
                'kode_atm_teller' => $data['kode_atm_teller'] ?? null,
                'kode_cabang' => $data['kode_cabang'] ?? null,
                'kode_pajak' => $kodePajak,
                'denda' => $denda,
                'tahun_transaksi' => (int) $tgl->year,
                'ttd_sspd' => (int) ($data['ttd_sspd'] ?? 1),
                'masa_pajak_1' => $data['masa_pajak_1'] ?? $skpd?->masa_pajak_1 ?? $sptpd?->masa_pajak_1,
                'masa_pajak_2' => $data['masa_pajak_2'] ?? $skpd?->masa_pajak_2 ?? $sptpd?->masa_pajak_2,
                'id_billing' => $data['id_billing'] ?? $skpd?->id_billing ?? $sptpd?->id_billing,
            ]);

            $child = $skpd?->children->first() ?? $sptpd?->children->first();
            SspdDetail::create([
                'no_sspd' => $noSspd,
                'kode_rekening' => $data['kode_rekening'] ?? $child?->kd_rek ?? SptpdRegistry::get($kodePajak)['default_rek'],
                'nama_rekening' => $data['nama_rekening'] ?? $child?->nm_rek ?? SptpdRegistry::get($kodePajak)['label'],
                'dp' => (float) ($data['dp'] ?? $child?->dp ?? $ketetapan),
                'tarif' => (float) ($data['tarif'] ?? $child?->tarif ?? SptpdRegistry::get($kodePajak)['default_tarif']),
                'denda' => $denda,
                'jumlah' => $setoran,
            ]);

            Pembayaran::create([
                'no_sspd' => $noSspd,
                'no_skpd' => $skpd?->no_skpd ?? $nomor,
                'no_tbp' => $noSspd,
                'author' => $actor,
                'jumlah' => $setoran,
                'tgl_bayar' => $tgl->toDateString(),
                'npwpd' => $sspd->npwpd,
                'setoran_wp' => $setoran,
                'kurang' => max(0, $totalSetoran - $setoran),
                'lebih' => max(0, $setoran - $totalSetoran),
            ]);

            // Mark upstream assessment & SPTPD records paid
            if ($skpd) {
                $skpd->update(['status' => 1]);
                if ($skpd->no_sptpd) {
                    $this->markSptpdPaid($skpd->no_sptpd, 1);
                }
            } elseif ($sptpd) {
                $this->markSptpdPaid($sptpd->no_sptpd, 1);
            }

            SopdCache::flushAnalytics();

            return $sspd->load('details');
        });
    }

    public function voidSspd(int $id): void
    {
        DB::transaction(function () use ($id) {
            $sspd = Sspd::findOrFail($id);
            if ($sspd->nomor) {
                $skpd = Skpd::where('no_skpd', $sspd->nomor)->first();
                if ($skpd) {
                    $skpd->update(['status' => 0]);
                    if ($skpd->no_sptpd) {
                        $this->markSptpdPaid($skpd->no_sptpd, 0);
                    }
                } else {
                    $this->markSptpdPaid($sspd->nomor, 0);
                }
            }

            SspdDetail::where('no_sspd', $sspd->no_sspd)->delete();
            Pembayaran::where('no_sspd', $sspd->no_sspd)->delete();
            $sspd->delete();
            SopdCache::flushAnalytics();
        });
    }

    private function markSptpdPaid(string $noSptpd, int $status): void
    {
        Sptpd::where('no_sptpd', $noSptpd)->update(['status' => $status]);
        $kode = SptpdRegistry::detectKodeFromNoSptpd($noSptpd);
        $meta = SptpdRegistry::get($kode);
        /** @var class-string<Model> $modelClass */
        $modelClass = $meta['model'];
        $modelClass::where('no_sptpd', $noSptpd)->update(['status' => $status]);
    }
}
