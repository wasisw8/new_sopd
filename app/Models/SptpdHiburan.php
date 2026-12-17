<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SptpdHiburan extends Model
{
    protected $table = 'sptpd_hiburan';
    public const CREATED_AT = 'created';
    public const UPDATED_AT = 'modified';
    protected $guarded = ['id'];
}
