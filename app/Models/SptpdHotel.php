<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SptpdHotel extends Model
{
    protected $table = 'sptpd_hotel';
    public const CREATED_AT = 'created';
    public const UPDATED_AT = 'modified';
    protected $guarded = ['id'];
}
