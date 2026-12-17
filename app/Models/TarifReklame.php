<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TarifReklame extends Model
{
    protected $table = 'tarif_reklame';
    public $timestamps = false;
    protected $guarded = ['id'];
}
