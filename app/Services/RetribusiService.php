<?php

namespace App\Services;

use App\Models\IdentitasPerusahaan;
use App\Models\PembayaranRet;
use App\Models\Skrd;
use App\Models\SkrdChild;
use App\Models\Sptrd;
use App\Models\SptrdChild;
use App\Models\Ssrd;
use App\Models\SsrdDetail;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class RetribusiService
{
    public function __construct(
        private readonly SopdNumberingService $numbering
    ) {
    }

    public function createSptrd(array $data, string $actor): Sptrd
    {
        return DB::transaction(function () use ($data, $actor) {
            $tgl = ! empty($data['tanggal']) ? Carbon::parse($data['tanggal']) : Carbon::now();
            $tahun = (int) ($data['tahun'] ?? $tgl->year);
            $noSptrd = $this->numbering->generateNoSptrd($tahun);
            $jumlah = (int) round((float) ($data['jumlah'] ?? 0));

            $sptrd = Sptrd::create([
                'no_sptrd' => $noSptrd,
                'masa_pajak1' => $data['masa_pajak1'] ?? $tgl->format('m'),
                'masa_pajak2' => $data['masa_pajak2'] ?? $tgl->format('m'),
                'tahun' => $tahun,
                'tahun2' => $tahun,
                'jumlah' => (string) $jumlah,
                'npwpd' => $data['npwpd'],
                'author' => $actor,
                'status' => 0,
                'tanggal' => $tgl->toDateString(),
            ]);

            SptrdChild::create([
                'no_sptrd' => $noSptrd,
                'kd_rek' => $data['kd_rek'] ?? '4.1.2.01.01',
                'nm_rek' => $data['nm_rek'] ?? 'Retribusi Jasa Umum / Pelayanan Pasar',
                'dp' => $jumlah,
                'tarif' => (int) ($data['tarif'] ?? 100),
                'jumlah' => $jumlah,
            ]);

            return $sptrd->load('children');
        });
    }

    public function createSkrd(array $data, string $actor): Skrd
    {
        return DB::transaction(function () use ($data, $actor) {
            $sptrd = ! empty($data['no_sptrd'])
                ? Sptrd::with('children')->where('no_sptrd', $data['no_sptrd'])->firstOrFail()
                : null;
            $npwpd = $data['npwpd'] ?? $sptrd?->npwpd;
            $wp = $npwpd ? IdentitasPerusahaan::where('npwpd_perusahaan', $npwpd)->first() : null;

            $tgl = ! empty($data['tgl']) ? Carbon::parse($data['tgl']) : Carbon::now();
            $tahun = (int) ($sptrd?->tahun ?? $tgl->year);
            $noSkrd = $this->numbering->generateNoSkrd($tahun);
            $jumlah = (int) round((float) ($data['jumlah'] ?? $sptrd?->jumlah ?? 0));

            $skrd = Skrd::create([
                'no_skrd' => $noSkrd,
                'no_sptrd' => $sptrd?->no_sptrd,
                'npwpd' => $npwpd,
                'nama' => $data['nama'] ?? ($wp?->nama_perusahaan ?? 'Wajib Retribusi'),
                'alamat' => $data['alamat'] ?? ($wp?->alamat_perusahaan ?? '-'),
                'nm_pemilik' => $wp?->nama_pemilik,
                'masa_pajak1' => $sptrd?->masa_pajak1 ?? $tgl->format('m'),
                'masa_pajak2' => $sptrd?->masa_pajak2 ?? $tgl->format('m'),
                'tahun' => (string) $tahun,
                'tahun2' => (string) $tahun,
                'tgl' => $tgl->toDateString(),
                'tgl_jth_tempo' => ! empty($data['tgl_jth_tempo']) ? Carbon::parse($data['tgl_jth_tempo'])->toDateString() : $tgl->copy()->addDays(30)->toDateString(),
                'no_kohir' => explode('.', $noSkrd)[0],
                'lokasi_pasar' => $data['lokasi_pasar'] ?? null,
                'jumlah' => (string) $jumlah,
                'kode_sptpd' => 'RET',
                'keperluan' => $data['keperluan'] ?? 'Retribusi Daerah',
                'volume' => $data['volume'] ?? 1,
                'status' => 0,
                'tahun_transaksi' => (int) $tgl->year,
                'author' => $actor,
            ]);

            $child = $sptrd?->children->first();
            SkrdChild::create([
                'skrd' => $noSkrd,
                'kd_rek' => $data['kd_rek'] ?? ($child?->kd_rek ?? '4.1.2.01.01'),
                'nm_rek' => $data['nm_rek'] ?? ($child?->nm_rek ?? 'Retribusi Pelayanan Pasar'),
                'dp' => (string) ($child?->dp ?? $jumlah),
                'tarif' => (string) ($child?->tarif ?? 100),
                'jumlah' => (string) $jumlah,
            ]);

            if ($sptrd) {
                $sptrd->update(['status' => 1]);
            }

            return $skrd->load('children');
        });
    }

    public function recordSsrd(array $data, string $actor): Ssrd
    {
        return DB::transaction(function () use ($data, $actor) {
            $skrd = Skrd::with('children')->where('no_skrd', $data['nomor'])->firstOrFail();
            if ((int) $skrd->status === 1) {
                throw new InvalidArgumentException("SKRD {$skrd->no_skrd} sudah berstatus LUNAS.");
            }

            $tgl = ! empty($data['tanggal']) ? Carbon::parse($data['tanggal']) : Carbon::now();
            $tahun = (int) ($skrd->tahun ?? $tgl->year);
            $noSsrd = $this->numbering->generateNoSsrd($tahun);
            $ketetapan = (int) round((float) ($data['ketetapan'] ?? $skrd->jumlah));
            $denda = (int) round((float) ($data['denda'] ?? 0));
            $total = $ketetapan + $denda;
            $setoran = isset($data['setoran']) && (int) $data['setoran'] > 0 ? (int) round((float) $data['setoran']) : $total;

            $ssrd = Ssrd::create([
                'no_ssrd' => $noSsrd,
                'dasar_setoran' => 1,
                'pembayaran' => (string) ($data['pembayaran'] ?? '1'),
                'tanggal' => $tgl->toDateString(),
                'nomor' => $skrd->no_skrd,
                'npwpd' => $skrd->npwpd,
                'nama_perusahaan' => $skrd->nama,
                'alamat_perusahaan' => $skrd->alamat,
                'nama_pemilik' => $skrd->nm_pemilik,
                'masa_pajak1' => $skrd->masa_pajak1,
                'masa_pajak2' => $skrd->masa_pajak2,
                'tahun_pajak' => $tahun,
                'keterangan' => $data['keterangan'] ?? null,
                'ketetapan' => $ketetapan,
                'setoran' => $setoran,
                'kurang' => max(0, $total - $setoran),
                'total_setoran' => $total,
                'denda' => $denda,
                'status' => 1,
                'kode_bank' => $data['kode_bank'] ?? null,
                'no_transaksi' => $data['no_transaksi'] ?? null,
                'kode_pajak' => 'RET',
                'lokasi_pasar' => $skrd->lokasi_pasar,
                'tahun_transaksi' => (int) $tgl->year,
                'user_created' => $actor,
            ]);

            $child = $skrd->children->first();
            SsrdDetail::create([
                'no_ssrd' => $noSsrd,
                'kode_rekening' => $child?->kd_rek ?? '4.1.2.01.01',
                'nama_rekening' => $child?->nm_rek ?? 'Retribusi Daerah',
                'dp' => (float) ($child?->dp ?? $ketetapan),
                'tarif' => (float) ($child?->tarif ?? 100),
                'denda' => $denda,
                'jumlah' => $setoran,
            ]);

            PembayaranRet::create([
                'no_ssrd' => $noSsrd,
                'no_skrd' => $skrd->no_skrd,
                'no_tbp' => $noSsrd,
                'author' => $actor,
                'jumlah' => $setoran,
                'tgl_bayar' => $tgl->toDateString(),
                'npwpd' => $skrd->npwpd,
                'setoran_wp' => $setoran,
                'kurang' => max(0, $total - $setoran),
                'lebih' => max(0, $setoran - $total),
            ]);

            $skrd->update(['status' => 1]);

            return $ssrd->load('details');
        });
    }

    public function voidSsrd(int $id): void
    {
        DB::transaction(function () use ($id) {
            $ssrd = Ssrd::findOrFail($id);
            if ($ssrd->nomor) {
                Skrd::where('no_skrd', $ssrd->nomor)->update(['status' => 0]);
            }
            SsrdDetail::where('no_ssrd', $ssrd->no_ssrd)->delete();
            PembayaranRet::where('no_ssrd', $ssrd->no_ssrd)->delete();
            $ssrd->delete();
        });
    }
}
