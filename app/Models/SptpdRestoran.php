<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SptpdRestoran extends Model
{
    protected $table = 'sptpd_restoran';
    public const CREATED_AT = 'created';
    public const UPDATED_AT = 'modified';
    protected $guarded = ['id'];
}
