<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sptrd extends Model
{
    protected $table = 'sptrd';
    public const CREATED_AT = 'created';
    public const UPDATED_AT = 'modified';
    protected $guarded = ['id'];

    public function children(): HasMany
    {
        return $this->hasMany(SptrdChild::class, 'no_sptrd', 'no_sptrd');
    }
}
