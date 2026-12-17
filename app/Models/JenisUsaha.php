<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisUsaha extends Model
{
    protected $table = 'jenis_usaha';
    protected $primaryKey = 'id_usaha';
    public $timestamps = false;
    protected $guarded = ['id_usaha'];
}
