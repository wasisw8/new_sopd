<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IdentitasPerusahaan extends Model
{
    protected $table = 'identitas_perusahaan';
    public const CREATED_AT = 'created';
    public const UPDATED_AT = 'modified';
    protected $guarded = ['id'];

    public function pemilik(): BelongsTo
    {
        return $this->belongsTo(IdentitasPemilik::class, 'npwpd_pemilik', 'npwpd_pemilik');
    }
}
