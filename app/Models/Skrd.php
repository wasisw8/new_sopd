<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Skrd extends Model
{
    protected $table = 'skrd';
    public const CREATED_AT = 'created';
    public const UPDATED_AT = 'modified';
    protected $guarded = ['id'];

    public function children(): HasMany
    {
        return $this->hasMany(SkrdChild::class, 'skrd', 'no_skrd');
    }
}
