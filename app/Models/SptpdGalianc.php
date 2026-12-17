<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SptpdGalianc extends Model
{
    protected $table = 'sptpd_galianc';
    public const CREATED_AT = 'created';
    public const UPDATED_AT = 'modified';
    protected $guarded = ['id'];

    public function details(): HasMany
    {
        return $this->hasMany(SptpdGaliancDetail::class, 'sptpd', 'no_sptpd');
    }
}
