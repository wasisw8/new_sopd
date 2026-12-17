<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PostHeader extends Model
{
    protected $table = 'postheader';
    public $timestamps = false;
    protected $guarded = ['id'];
}
