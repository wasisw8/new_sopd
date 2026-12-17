<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PostDetail extends Model
{
    protected $table = 'postdetail';
    public $timestamps = false;
    protected $guarded = ['id'];
}
