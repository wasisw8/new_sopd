<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuByModul extends Model
{
    protected $table = 'menu_by_modul';
    public $timestamps = false;
    protected $guarded = ['id'];
}
