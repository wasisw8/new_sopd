<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StatusUsaha extends Model
{
    protected $table = 'status';
    protected $primaryKey = 'id_status';
    public $timestamps = false;
    protected $guarded = ['id_status'];
}
