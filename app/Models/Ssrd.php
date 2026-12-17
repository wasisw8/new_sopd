<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ssrd extends Model
{
    protected $table = 'ssrd';
    public const CREATED_AT = 'created';
    public const UPDATED_AT = 'modified';
    protected $guarded = ['id'];

    public function details(): HasMany
    {
        return $this->hasMany(SsrdDetail::class, 'no_ssrd', 'no_ssrd');
    }
}
