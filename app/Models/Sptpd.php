<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sptpd extends Model
{
    protected $table = 'sptpd';
    protected $primaryKey = 'no_sptpd';
    public $incrementing = false;
    protected $keyType = 'string';

    public const CREATED_AT = 'created';
    public const UPDATED_AT = 'modified';

    protected $guarded = [];

    public function children(): HasMany
    {
        return $this->hasMany(SptpdChild::class, 'no_sptpd', 'no_sptpd');
    }

    public function perusahaan(): BelongsTo
    {
        return $this->belongsTo(IdentitasPerusahaan::class, 'npwpd', 'npwpd_perusahaan');
    }
}
