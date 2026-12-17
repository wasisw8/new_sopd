<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Skpdn extends Model
{
    protected $table = 'skpdn';
    public const CREATED_AT = 'created';
    public const UPDATED_AT = 'modified';
    protected $guarded = ['id'];
}
