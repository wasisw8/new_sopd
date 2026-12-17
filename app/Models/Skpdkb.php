<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Skpdkb extends Model
{
    protected $table = 'skpdkb';
    public const CREATED_AT = 'created';
    public const UPDATED_AT = 'modified';
    protected $guarded = ['id'];

    public function children(): HasMany
    {
        return $this->hasMany(SkpdkbChild::class, 'skpdkb', 'no_skpdkb');
    }
}
