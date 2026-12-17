<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Skpdkbt extends Model
{
    protected $table = 'skpdkbt';
    public const CREATED_AT = 'created';
    public const UPDATED_AT = 'modified';
    protected $guarded = ['id'];

    public function details(): HasMany
    {
        return $this->hasMany(SkpdkbtDetail::class, 'no_skpdkbt', 'no_skpdkbt');
    }
}
