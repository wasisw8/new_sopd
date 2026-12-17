<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrhkasinPkd extends Model
{
    protected $table = 'trhkasin_pkd';
    protected $primaryKey = 'no_sts';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;
    protected $guarded = [];
}
