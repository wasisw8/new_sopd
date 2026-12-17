<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SuratTegur4 extends Model
{
    protected $table = 'surat_tegur4';
    protected $primaryKey = 'id_surat_tegur';
    public const CREATED_AT = 'created';
    public const UPDATED_AT = 'modified';
    protected $guarded = ['id_surat_tegur'];
}
