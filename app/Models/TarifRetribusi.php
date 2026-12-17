<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TarifRetribusi extends Model
{
    protected $table = 'tarif_retribusi';
    public $timestamps = false;
    protected $guarded = ['id'];
}
