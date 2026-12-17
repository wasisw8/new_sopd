<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FiskalReklame extends Model
{
    protected $table = 'fiskal_reklame';
    public const CREATED_AT = 'created';
    public const UPDATED_AT = 'modified';
    protected $guarded = ['id'];
}
