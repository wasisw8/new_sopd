<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class IdentitasPemilik extends Model
{
    protected $table = 'identitas_pemilik';
    public const CREATED_AT = 'created';
    public const UPDATED_AT = 'modified';
    protected $guarded = ['id'];

    public function perusahaan(): HasMany
    {
        return $this->hasMany(IdentitasPerusahaan::class, 'npwpd_pemilik', 'npwpd_pemilik');
    }
}
