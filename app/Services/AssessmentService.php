<?php

namespace App\Services;

use App\Models\NhpChild;
use App\Models\NotaHitung;
use App\Models\Skpd;
use App\Models\SkpdChild;
use App\Models\Sptpd;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AssessmentService
{
    public function __construct(
        private readonly SopdNumberingService $numbering,
        private readonly SptpdService $sptpdService
    ) {
    }

    public function createNotaHitung(array $data, string $actor): NotaHitung
    {
        return DB::transaction(function () use ($data, $actor) {
            $detail = $this->sptpdService->getDetailForNota($data['sptpd']);
            $kode = $data['nama_sptpd'] ?? $detail['kode_sptpd'];
            $tahun = (int) ($data['tahun'] ?? $detail['tahun'] ?? date('Y'));
            $tgl = ! empty($data['tgl']) ? Carbon::parse($data['tgl']) : Carbon::now();
            $tglTempo = ! empty($data['tgl_tempo']) ? Carbon::parse($data['tgl_tempo']) : $tgl->copy()->addDays(30);

            $noNota = $this->numbering->generateNoNota($kode, $tahun);

            $dp = (float) ($data['dp'] ?? $detail['dp']);
            $tarif = (float) ($data['tarif'] ?? $detail['tarif']);
            $kenaikan = (float) ($data['kenaikan'] ?? 0);
            $denda = (float) ($data['denda'] ?? 0);
            $kompensasi = (float) ($data['kompensasi'] ?? 0);
            $bunga = (float) ($data['bunga'] ?? 0);
            $pokok = isset($data['pokok']) ? (float) $data['pokok'] : round($dp * ($tarif / 100));
            if ($pokok <= 0 && $detail['jumlah'] > 0) {
                $pokok = $detail['jumlah'];
            }
            $total = max(0, round($pokok + $kenaikan + $denda + $bunga - $kompensasi));

            $nota = NotaHitung::create([
                'no_nota' => $noNota,
                'sptpd' => $detail['no_sptpd'],
                'npwpd' => $detail['npwpd'],
                'cara_hitung' => (int) ($data['cara_hitung'] ?? 1),
                'nama' => $detail['nama_pemilik'],
                'alamat' => $detail['alamat_pemilik'],
                'nama_perusahaan' => $detail['nama_perusahaan'],
                'alamat_perusahaan' => $detail['alamat_perusahaan'],
                'masa_pajak1' => $detail['masa_pajak1'],
                'masa_pajak2' => $detail['masa_pajak2'],
                'tahun' => $tahun,
                'tgl' => $tgl->toDateString(),
                'jumlah' => (string) $total,
                'nama_sptpd' => $kode,
                'author' => $actor,
                'status' => 0,
                'ket_nhp' => $data['ket_nhp'] ?? null,
                'tgl_tempo' => $tglTempo->toDateString(),
                'tgl_terbit' => $tgl->toDateString(),
                'masa_pajak_1' => $detail['masa_pajak_1'],
                'masa_pajak_2' => $detail['masa_pajak_2'],
            ]);

            NhpChild::create([
                'no_nota' => $noNota,
                'kd_rek' => $data['kd_rek'] ?? $detail['kd_rek'],
                'nm_rek' => $data['nm_rek'] ?? $detail['nm_rek'],
                'dp' => $dp,
                'tarif' => $tarif,
                'kenaikan' => $kenaikan,
                'denda' => $denda,
                'kompensasi' => $kompensasi,
                'bunga' => $bunga,
                'jumlah' => $total,
                'ket' => $data['ket_nhp'] ?? null,
                'sptpd' => $detail['no_sptpd'],
            ]);

            Sptpd::where('no_sptpd', $detail['no_sptpd'])->update(['status' => 1]);
            SopdCache::flushAnalytics();

            return $nota->load('children');
        });
    }

    public function deleteNotaHitung(int $id): void
    {
        DB::transaction(function () use ($id) {
            $nota = NotaHitung::findOrFail($id);
            if ($nota->sptpd) {
                Sptpd::where('no_sptpd', $nota->sptpd)->update(['status' => 0]);
            }
            NhpChild::where('no_nota', $nota->no_nota)->delete();
            $nota->delete();
            SopdCache::flushAnalytics();
        });
    }

    public function createSkpd(array $data, string $actor): Skpd
    {
        return DB::transaction(function () use ($data, $actor) {
            $nota = NotaHitung::with('children')->where('no_nota', $data['nota_hitung'])->firstOrFail();
            $kode = $nota->nama_sptpd ?: SptpdRegistry::detectKodeFromNoSptpd($nota->sptpd);
            $tahun = (int) ($nota->tahun ?? date('Y'));
            $tgl = ! empty($data['tgl']) ? Carbon::parse($data['tgl']) : Carbon::now();
            $tglTempo = ! empty($data['tgl_jth_tempo'])
                ? Carbon::parse($data['tgl_jth_tempo'])
                : ($nota->tgl_tempo ? Carbon::parse($nota->tgl_tempo) : $tgl->copy()->addDays(30));

            $noSkpd = $this->numbering->generateNoSkpd($kode, $tahun);
            $idBilling = $this->numbering->generateIdBilling($kode, $tahun);
            $noKohir = explode('.', $noSkpd)[0];

            $skpd = Skpd::create([
                'no_skpd' => $noSkpd,
                'nota_hitung' => $nota->no_nota,
                'npwpd' => $nota->npwpd,
                'nama' => $nota->nama_perusahaan,
                'alamat' => $nota->alamat_perusahaan,
                'nm_pemilik' => $nota->nama,
                'alamat_pemilik' => $nota->alamat,
                'masa_pajak1' => $nota->masa_pajak1,
                'masa_pajak2' => $nota->masa_pajak2,
                'tahun' => (string) $tahun,
                'tgl_jth_tempo' => $tglTempo->toDateString(),
                'tgl' => $tgl->toDateString(),
                'no_sptpd' => $nota->sptpd,
                'no_kohir' => $noKohir,
                'jumlah' => (string) ($data['jumlah'] ?? $nota->jumlah),
                'kode_sptpd' => $kode,
                'author' => $actor,
                'status' => 0,
                'tahun_transaksi' => (int) date('Y'),
                'id_ttd' => $data['id_ttd'] ?? '1',
                'ket_skpd' => $data['ket_skpd'] ?? $nota->ket_nhp,
                'masa_pajak_1' => $nota->masa_pajak_1,
                'masa_pajak_2' => $nota->masa_pajak_2,
                'id_billing' => $idBilling,
            ]);

            foreach ($nota->children as $child) {
                SkpdChild::create([
                    'skpd' => $noSkpd,
                    'kd_rek' => $child->kd_rek,
                    'nm_rek' => $child->nm_rek,
                    'dp' => (string) $child->dp,
                    'tarif' => (string) $child->tarif,
                    'kenaikan' => (string) $child->kenaikan,
                    'denda' => (string) $child->denda,
                    'kompensasi' => (string) $child->kompensasi,
                    'bunga' => (string) $child->bunga,
                    'jumlah' => (string) $child->jumlah,
                    'ket' => $child->ket,
                ]);
            }

            $nota->update(['status' => 1]);
            SopdCache::flushAnalytics();

            return $skpd->load('children');
        });
    }

    public function deleteSkpd(int $id): void
    {
        DB::transaction(function () use ($id) {
            $skpd = Skpd::findOrFail($id);
            if ($skpd->nota_hitung) {
                NotaHitung::where('no_nota', $skpd->nota_hitung)->update(['status' => 0]);
            }
            SkpdChild::where('skpd', $skpd->no_skpd)->delete();
            $skpd->delete();
            SopdCache::flushAnalytics();
        });
    }
}
