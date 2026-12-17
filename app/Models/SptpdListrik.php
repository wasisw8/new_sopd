<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SptpdListrik extends Model
{
    protected $table = 'sptpd_listrik';
    public const CREATED_AT = 'created';
    public const UPDATED_AT = 'modified';
    protected $guarded = ['id'];
}
