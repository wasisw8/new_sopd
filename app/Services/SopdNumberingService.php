<?php

namespace App\Services;

use App\Models\FiskalReklame;
use App\Models\Hsts;
use App\Models\IdentitasPemilik;
use App\Models\IdentitasPerusahaan;
use App\Models\NotaHitung;
use App\Models\Pengukuhan;
use App\Models\Register;
use App\Models\Skpd;
use App\Models\Skpdkb;
use App\Models\Skpdkbt;
use App\Models\Skpdlb;
use App\Models\Skpdn;
use App\Models\Skrd;
use App\Models\Sptpd;
use App\Models\Sptrd;
use App\Models\Sspd;
use App\Models\Ssrd;
use App\Models\Stpd;
use App\Models\SuratPaksa;
use App\Models\SuratTegur;
use App\Models\SuratTegur2;
use App\Models\SuratTegur3;
use App\Models\SuratTegur4;

class SopdNumberingService
{
    public function generateNoDaftar(?int $year = null): string
    {
        $year ??= (int) date('Y');
        $prefix = "REG-{$year}-";
        $max = Register::where('no_daftar', 'like', $prefix . '%')
            ->orderByDesc('id')
            ->limit(100)
            ->pluck('no_daftar')
            ->map(fn ($v) => (int) substr((string) $v, strlen($prefix)))
            ->max() ?? 0;

        return $prefix . str_pad((string) ($max + 1), 4, '0', STR_PAD_LEFT);
    }

    public function generateNpwpdPemilik(?string $kec = '01', ?string $kel = '0101'): string
    {
        $kec = str_pad(preg_replace('/\D+/', '', (string) $kec) ?: '01', 2, '0', STR_PAD_LEFT);
        $kel = str_pad(preg_replace('/\D+/', '', (string) $kel) ?: '0101', 4, '0', STR_PAD_LEFT);

        $max = IdentitasPemilik::orderByDesc('id')
            ->limit(100)
            ->pluck('npwpd_pemilik')
            ->map(function ($v) {
                $parts = explode('.', (string) $v);
                return isset($parts[2]) ? (int) $parts[2] : 0;
            })
            ->max() ?? 0;

        $seq = str_pad((string) ($max + 1), 7, '0', STR_PAD_LEFT);

        return "P.1.{$seq}.{$kec}.{$kel}";
    }

    public function generateNpwpdPerusahaan(string $kodePajak = '1', ?string $kec = '01', ?string $kel = '0101'): string
    {
        $pajakDigit = substr(preg_replace('/\D+/', '', $kodePajak) ?: '1', 0, 1);
        $pajak2 = str_pad($pajakDigit, 2, '0', STR_PAD_LEFT);
        $kec = str_pad(preg_replace('/\D+/', '', (string) $kec) ?: '01', 2, '0', STR_PAD_LEFT);
        $kel = str_pad(preg_replace('/\D+/', '', (string) $kel) ?: '0101', 4, '0', STR_PAD_LEFT);

        $max = IdentitasPerusahaan::orderByDesc('id')
            ->limit(100)
            ->pluck('npwpd_perusahaan')
            ->map(function ($v) {
                $parts = explode('.', (string) $v);
                return isset($parts[2]) ? (int) $parts[2] : 0;
            })
            ->max() ?? 0;

        $seq = str_pad((string) ($max + 1), 7, '0', STR_PAD_LEFT);

        return "{$pajakDigit}.{$pajak2}.{$seq}.{$kec}.{$kel}";
    }

    public function generateNoUkuh(): string
    {
        $max = Pengukuhan::orderByDesc('id')
            ->limit(100)
            ->pluck('no_ukuh')
            ->map(fn ($v) => (int) preg_replace('/\D+/', '', (string) $v))
            ->max() ?? 0;

        return str_pad((string) ($max + 1), 9, '0', STR_PAD_LEFT);
    }

    public function generateNoSptpd(string $kodeSptpd, ?int $tahun = null): string
    {
        $tahun ??= (int) date('Y');
        $kode = strtoupper($kodeSptpd);
        $yy = substr((string) $tahun, -2);
        $suffix = "/{$kode}/{$yy}";

        $max = Sptpd::where('no_sptpd', 'like', '%' . $suffix)
            ->orderByDesc('no_sptpd')
            ->limit(100)
            ->pluck('no_sptpd')
            ->map(fn ($v) => (int) explode('/', (string) $v)[0])
            ->max() ?? 0;

        return str_pad((string) ($max + 1), 6, '0', STR_PAD_LEFT) . $suffix;
    }

    public function generateNoNota(string $kodeSptpd, ?int $tahun = null): string
    {
        $tahun ??= (int) date('Y');
        $kode = strtoupper($kodeSptpd);
        $yy = substr((string) $tahun, -2);
        $suffix = "/NHP/{$kode}/{$yy}";

        $max = NotaHitung::where('no_nota', 'like', '%' . $suffix)
            ->orderByDesc('id')
            ->limit(100)
            ->pluck('no_nota')
            ->map(fn ($v) => (int) explode('/', (string) $v)[0])
            ->max() ?? 0;

        return str_pad((string) ($max + 1), 6, '0', STR_PAD_LEFT) . $suffix;
    }

    public function generateNoSkpd(string $kodeSptpd, ?int $tahun = null): string
    {
        $tahun ??= (int) date('Y');
        $kode = strtoupper($kodeSptpd);
        $yy = substr((string) $tahun, -2);
        $suffix = ".{$kode}.{$yy}";

        $max = Skpd::where('no_skpd', 'like', '%' . $suffix)
            ->orderByDesc('id')
            ->limit(100)
            ->pluck('no_skpd')
            ->map(fn ($v) => (int) explode('.', (string) $v)[0])
            ->max() ?? 0;

        return str_pad((string) ($max + 1), 6, '0', STR_PAD_LEFT) . $suffix;
    }

    public function generateNoSspd(?int $tahun = null): string
    {
        $tahun ??= (int) date('Y');
        $yy = substr((string) $tahun, -2);
        $suffix = "/SSPD/{$yy}";

        $max = Sspd::where('no_sspd', 'like', '%' . $suffix)
            ->orderByDesc('id')
            ->limit(100)
            ->pluck('no_sspd')
            ->map(fn ($v) => (int) explode('/', (string) $v)[0])
            ->max() ?? 0;

        return str_pad((string) ($max + 1), 6, '0', STR_PAD_LEFT) . $suffix;
    }

    public function generateIdBilling(string $kodeSptpd, ?int $tahun = null): string
    {
        $tahun ??= (int) date('Y');
        $yy = substr((string) $tahun, -2);
        $ujung = strtoupper($kodeSptpd) === 'REK' ? '03' : '07';
        $prefix = "6103";

        $max = max(
            Skpd::whereNotNull('id_billing')->orderByDesc('id')->limit(100)->pluck('id_billing')->map(fn ($v) => (int) substr((string) $v, 4, 10))->max() ?? 0,
            Sptpd::whereNotNull('id_billing')->orderByDesc('created')->limit(100)->pluck('id_billing')->map(fn ($v) => (int) substr((string) $v, 4, 10))->max() ?? 0
        );

        $seq = str_pad((string) ($max + 1), 10, '0', STR_PAD_LEFT);

        return "{$prefix}{$seq}{$yy}{$ujung}";
    }

    private function nextPrefixedSeq(string $modelClass, string $column, string $suffix, int $pad = 6, string $sep = '/'): string
    {
        $pk = (new $modelClass())->getKeyName();
        $max = $modelClass::where($column, 'like', '%' . $suffix)
            ->orderByDesc($pk)
            ->limit(100)
            ->pluck($column)
            ->map(fn ($v) => (int) explode($sep, (string) $v)[0])
            ->max() ?? 0;

        return str_pad((string) ($max + 1), $pad, '0', STR_PAD_LEFT) . $suffix;
    }

    public function generateNoStpd(?int $tahun = null): string
    {
        $yy = substr((string) ($tahun ?? date('Y')), -2);
        return $this->nextPrefixedSeq(Stpd::class, 'no_stpd', "/STPD/{$yy}");
    }

    public function generateNoSkpdkb(?int $tahun = null): string
    {
        $yy = substr((string) ($tahun ?? date('Y')), -2);
        return $this->nextPrefixedSeq(Skpdkb::class, 'no_skpdkb', "/KB/{$yy}");
    }

    public function generateNoSkpdkbt(?int $tahun = null): string
    {
        $yy = substr((string) ($tahun ?? date('Y')), -2);
        return $this->nextPrefixedSeq(Skpdkbt::class, 'no_skpdkbt', "/KBT/{$yy}");
    }

    public function generateNoSkpdlb(?int $tahun = null): string
    {
        $yy = substr((string) ($tahun ?? date('Y')), -2);
        return $this->nextPrefixedSeq(Skpdlb::class, 'no_skpdlb', "/LB/{$yy}");
    }

    public function generateNoSkpdn(?int $tahun = null): string
    {
        $yy = substr((string) ($tahun ?? date('Y')), -2);
        return $this->nextPrefixedSeq(Skpdn::class, 'no_skpdn', "/N/{$yy}");
    }

    public function generateNoTeguran(int $level, ?int $tahun = null): string
    {
        $yy = substr((string) ($tahun ?? date('Y')), -2);
        return match ($level) {
            1 => $this->nextPrefixedSeq(SuratTegur2::class, 'no_teguran', "/TEG-I/{$yy}"),
            2 => $this->nextPrefixedSeq(SuratTegur3::class, 'no_teguran', "/TEG-II/{$yy}"),
            3 => $this->nextPrefixedSeq(SuratTegur4::class, 'no_teguran', "/TEG-III/{$yy}"),
            default => $this->nextPrefixedSeq(SuratTegur::class, 'no_teguran', "/PBR/{$yy}"),
        };
    }

    public function generateNoSuratPaksa(?int $tahun = null): string
    {
        $yy = substr((string) ($tahun ?? date('Y')), -2);
        return $this->nextPrefixedSeq(SuratPaksa::class, 'nomor', "/SP/{$yy}");
    }

    public function generateNoFiskal(?int $tahun = null): string
    {
        $year = $tahun ?? (int) date('Y');
        $prefix = "FSK-REK-{$year}-";
        $max = FiskalReklame::where('no_fiskal', 'like', $prefix . '%')
            ->orderByDesc('id')
            ->limit(100)
            ->pluck('no_fiskal')
            ->map(fn ($v) => (int) substr((string) $v, strlen($prefix)))
            ->max() ?? 0;

        return $prefix . str_pad((string) ($max + 1), 4, '0', STR_PAD_LEFT);
    }

    public function generateNoSptrd(?int $tahun = null): string
    {
        $yy = substr((string) ($tahun ?? date('Y')), -2);
        return $this->nextPrefixedSeq(Sptrd::class, 'no_sptrd', "/SPTRD/{$yy}");
    }

    public function generateNoSkrd(?int $tahun = null): string
    {
        $yy = substr((string) ($tahun ?? date('Y')), -2);
        return $this->nextPrefixedSeq(Skrd::class, 'no_skrd', ".SKRD.{$yy}", 6, '.');
    }

    public function generateNoSsrd(?int $tahun = null): string
    {
        $yy = substr((string) ($tahun ?? date('Y')), -2);
        return $this->nextPrefixedSeq(Ssrd::class, 'no_ssrd', "/SSRD/{$yy}");
    }

    public function generateNoSts(?int $tahun = null): string
    {
        $yy = substr((string) ($tahun ?? date('Y')), -2);
        return $this->nextPrefixedSeq(Hsts::class, 'nosts', "/STS/BPD/{$yy}", 4);
    }
}
