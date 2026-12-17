<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PembayaranRet extends Model
{
    protected $table = 'pembayaran_ret';
    public const CREATED_AT = 'created';
    public const UPDATED_AT = 'modified';
    protected $guarded = ['id'];
}
