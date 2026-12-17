<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SptpdBurungWalet extends Model
{
    protected $table = 'sptpd_burung_walet';
    public const CREATED_AT = 'created';
    public const UPDATED_AT = 'modified';
    protected $guarded = ['id'];
}
