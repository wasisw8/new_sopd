<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sspd extends Model
{
    protected $table = 'sspd';
    public const CREATED_AT = 'created';
    public const UPDATED_AT = 'modified';
    protected $guarded = ['id'];

    public function details(): HasMany
    {
        return $this->hasMany(SspdDetail::class, 'no_sspd', 'no_sspd');
    }
}
