<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LokasiPasar extends Model
{
    protected $table = 'lokasi_pasar';
    public $timestamps = false;
    protected $guarded = ['id'];
}
