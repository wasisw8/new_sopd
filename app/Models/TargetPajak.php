<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TargetPajak extends Model
{
    protected $table = 'target_pajak';
    public $timestamps = false;
    protected $guarded = ['id'];
}
