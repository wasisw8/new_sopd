<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SptpdReklame extends Model
{
    protected $table = 'sptpd_reklame';
    public const CREATED_AT = 'created';
    public const UPDATED_AT = 'modified';
    protected $guarded = ['id'];

    public function details(): HasMany
    {
        return $this->hasMany(SptpdReklameDetail::class, 'no_sptpd', 'no_sptpd');
    }
}
