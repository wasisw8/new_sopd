<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SptpdAirBawahTanah extends Model
{
    protected $table = 'sptpd_air_bawah_tanah';
    public const CREATED_AT = 'created';
    public const UPDATED_AT = 'modified';
    protected $guarded = ['id'];
}
