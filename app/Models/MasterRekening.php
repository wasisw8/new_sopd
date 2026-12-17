<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterRekening extends Model
{
    protected $table = 'master_rekening';
    public const CREATED_AT = 'created';
    public const UPDATED_AT = null;
    protected $guarded = ['id'];
}
