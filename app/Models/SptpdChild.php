<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SptpdChild extends Model
{
    protected $table = 'sptpd_child';
    public $timestamps = false;
    protected $guarded = ['id'];
}
