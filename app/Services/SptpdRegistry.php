<?php

namespace App\Services;

use App\Models\SptpdAirBawahTanah;
use App\Models\SptpdBurungWalet;
use App\Models\SptpdGalianc;
use App\Models\SptpdHiburan;
use App\Models\SptpdHotel;
use App\Models\SptpdListrik;
use App\Models\SptpdParkir;
use App\Models\SptpdReklame;
use App\Models\SptpdRestoran;
use InvalidArgumentException;

class SptpdRegistry
{
    public const TYPES = [
        'HTL' => [
            'kode' => 'HTL',
            'kode_pajak' => '01',
            'label' => 'Pajak Hotel',
            'short' => 'Hotel',
            'model' => SptpdHotel::class,
            'table' => 'sptpd_hotel',
            'company_col' => 'nama_perusahaan',
            'author_col' => 'author',
            'year_col' => 'thn',
            'rekening_col' => 'gol_hotel',
            'default_tarif' => 10,
            'default_rek' => '4.1.1.01.07',
            'color' => '#2d4fe0',
        ],
        'RES' => [
            'kode' => 'RES',
            'kode_pajak' => '02',
            'label' => 'Pajak Restoran',
            'short' => 'Restoran',
            'model' => SptpdRestoran::class,
            'table' => 'sptpd_restoran',
            'company_col' => 'nama',
            'author_col' => 'author',
            'year_col' => 'thn_pajak',
            'rekening_col' => 'gol_restoran',
            'default_tarif' => 10,
            'default_rek' => '4.1.1.02.01',
            'color' => '#5fe3c8',
        ],
        'HIB' => [
            'kode' => 'HIB',
            'kode_pajak' => '03',
            'label' => 'Pajak Hiburan',
            'short' => 'Hiburan',
            'model' => SptpdHiburan::class,
            'table' => 'sptpd_hiburan',
            'company_col' => 'nama_perusahaan',
            'author_col' => 'author',
            'year_col' => null,
            'rekening_col' => 'jenis_hiburan',
            'default_tarif' => 15,
            'default_rek' => '4.1.1.03.01',
            'color' => '#3168ae',
        ],
        'REK' => [
            'kode' => 'REK',
            'kode_pajak' => '04',
            'label' => 'Pajak Reklame',
            'short' => 'Reklame',
            'model' => SptpdReklame::class,
            'table' => 'sptpd_reklame',
            'company_col' => 'perusahaan',
            'author_col' => 'author',
            'year_col' => 'tahun_pajak',
            'rekening_col' => null,
            'default_tarif' => 25,
            'default_rek' => '4.1.1.04.01',
            'color' => '#e08a1e',
        ],
        'LIS' => [
            'kode' => 'LIS',
            'kode_pajak' => '05',
            'label' => 'Pajak Penerangan Jalan',
            'short' => 'Penerangan Jalan',
            'model' => SptpdListrik::class,
            'table' => 'sptpd_listrik',
            'company_col' => 'nama_perusahaan',
            'author_col' => 'author',
            'year_col' => 'tahun_pajak',
            'rekening_col' => 'gol_tarif',
            'default_tarif' => 10,
            'default_rek' => '4.1.1.05.01',
            'color' => '#1b2a5f',
        ],
        'GAL' => [
            'kode' => 'GAL',
            'kode_pajak' => '06',
            'label' => 'Pajak Mineral Bukan Logam & Batuan',
            'short' => 'Minerba / Galian C',
            'model' => SptpdGalianc::class,
            'table' => 'sptpd_galianc',
            'company_col' => 'nama_perusahaan',
            'author_col' => 'author',
            'year_col' => 'tahun_pajak',
            'rekening_col' => 'rekening',
            'default_tarif' => 20,
            'default_rek' => '4.1.1.06.01',
            'color' => '#35807c',
        ],
        'PKR' => [
            'kode' => 'PKR',
            'kode_pajak' => '07',
            'label' => 'Pajak Parkir',
            'short' => 'Parkir',
            'model' => SptpdParkir::class,
            'table' => 'sptpd_parkir',
            'company_col' => 'nama_perusahaan',
            'author_col' => 'author_session',
            'year_col' => null,
            'rekening_col' => 'golongan',
            'default_tarif' => 20,
            'default_rek' => '4.1.1.07.01',
            'color' => '#518ad8',
        ],
        'AIR' => [
            'kode' => 'AIR',
            'kode_pajak' => '08',
            'label' => 'Pajak Air Tanah',
            'short' => 'Air Tanah',
            'model' => SptpdAirBawahTanah::class,
            'table' => 'sptpd_air_bawah_tanah',
            'company_col' => 'nama_perusahaan',
            'author_col' => 'author_session',
            'year_col' => null,
            'rekening_col' => 'gol_air',
            'default_tarif' => 20,
            'default_rek' => '4.1.1.08.01',
            'color' => '#18744b',
        ],
        'WLT' => [
            'kode' => 'WLT',
            'kode_pajak' => '09',
            'label' => 'Pajak Sarang Burung Walet',
            'short' => 'Burung Walet',
            'model' => SptpdBurungWalet::class,
            'table' => 'sptpd_burung_walet',
            'company_col' => 'nama_perusahaan',
            'author_col' => 'author_session',
            'year_col' => 'tahun_pajak',
            'rekening_col' => 'golongan',
            'default_tarif' => 10,
            'default_rek' => '4.1.1.09.01',
            'color' => '#9a5508',
        ],
    ];

    public static function all(): array
    {
        return self::TYPES;
    }

    public static function get(string $kode): array
    {
        $key = strtoupper($kode);
        if (! isset(self::TYPES[$key])) {
            throw new InvalidArgumentException("Jenis SPTPD '{$kode}' tidak dikenal.");
        }

        return self::TYPES[$key];
    }

    public static function exists(string $kode): bool
    {
        return isset(self::TYPES[strtoupper($kode)]);
    }

    public static function detectKodeFromNoSptpd(?string $noSptpd): string
    {
        $parts = preg_split('/[\/.]/', (string) $noSptpd);
        if (isset($parts[1]) && self::exists($parts[1])) {
            return strtoupper($parts[1]);
        }

        return 'HTL';
    }
}
