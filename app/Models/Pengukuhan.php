<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengukuhan extends Model
{
    protected $table = 'pengukuhan';
    public const CREATED_AT = 'created';
    public const UPDATED_AT = 'modified';
    protected $guarded = ['id'];
}
