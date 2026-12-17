<?php

namespace App\Services;

use App\Models\Dsts;
use App\Models\Hsts;
use App\Models\Sspd;
use App\Models\TrdkasinPkd;
use App\Models\TrhkasinPkd;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class RealisasiStsService
{
    public function __construct(
        private readonly SopdNumberingService $numbering
    ) {
    }

    public function createSts(array $data): Hsts
    {
        return DB::transaction(function () use ($data) {
            $tgl = ! empty($data['tglsts']) ? Carbon::parse($data['tglsts']) : Carbon::now();
            $nosts = ! empty($data['nosts']) ? $data['nosts'] : $this->numbering->generateNoSts((int) $tgl->year);

            $sspdIds = $data['sspd_ids'] ?? [];
            $sspds = ! empty($sspdIds)
                ? Sspd::with('details')->whereIn('id', $sspdIds)->get()
                : collect();

            $total = $sspds->isNotEmpty()
                ? (float) $sspds->sum('total_setoran')
                : (float) ($data['jumlah'] ?? 0);

            $hsts = Hsts::create([
                'nosts' => $nosts,
                'tglsts' => $tgl->toDateString(),
                'bank' => $data['bank'] ?? 'BPD KALBAR',
                'norek' => $data['norek'] ?? '1001.002345.01',
                'jumlah' => $total,
            ]);

            if ($sspds->isNotEmpty()) {
                foreach ($sspds as $sp) {
                    $detail = $sp->details->first();
                    $kdRek = $detail?->kode_rekening ?? SptpdRegistry::get($sp->kode_pajak ?: 'HTL')['default_rek'];
                    $amt = (float) ($sp->total_setoran ?? $sp->setoran ?? 0);

                    Dsts::create([
                        'nosts' => $nosts,
                        'no_sspd' => $sp->no_sspd,
                        'kdrek' => $kdRek,
                        'uraian' => ($detail?->nama_rekening ?? 'Setoran Pajak') . ' — ' . ($sp->nama_perusahaan ?? ''),
                        'jumlah' => $amt,
                    ]);

                    TrdkasinPkd::create([
                        'kd_skpd' => '4.04.01',
                        'no_sts' => $nosts,
                        'kd_rek5' => $kdRek,
                        'rupiah' => $amt,
                    ]);
                }
            } else {
                $kdRek = $data['kdrek'] ?? '4.1.1.01.07';
                Dsts::create([
                    'nosts' => $nosts,
                    'no_sspd' => $data['no_sspd'] ?? '-',
                    'kdrek' => $kdRek,
                    'uraian' => $data['uraian'] ?? 'Setoran Pajak Daerah',
                    'jumlah' => $total,
                ]);
                TrdkasinPkd::create([
                    'kd_skpd' => '4.04.01',
                    'no_sts' => $nosts,
                    'kd_rek5' => $kdRek,
                    'rupiah' => $total,
                ]);
            }

            TrhkasinPkd::create([
                'no_sts' => $nosts,
                'no_bukti' => $nosts,
                'kd_skpd' => '4.04.01',
                'tgl_sts' => $tgl->toDateString(),
                'keterangan' => $data['keterangan'] ?? 'Penyetoran STS Kas Daerah Bapenda Sanggau',
                'total' => $total,
                'kd_bank' => $data['bank'] ?? 'BPD',
                'rek_bank' => $data['norek'] ?? '1001.002345.01',
                'status' => '1',
            ]);

            return $hsts->load('details');
        });
    }

    public function deleteSts(string $nosts): void
    {
        DB::transaction(function () use ($nosts) {
            Dsts::where('nosts', $nosts)->delete();
            TrdkasinPkd::where('no_sts', $nosts)->delete();
            TrhkasinPkd::where('no_sts', $nosts)->delete();
            Hsts::where('nosts', $nosts)->delete();
        });
    }
}
