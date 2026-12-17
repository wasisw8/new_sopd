<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Skpdlb extends Model
{
    protected $table = 'skpdlb';
    public const CREATED_AT = 'created';
    public const UPDATED_AT = 'modified';
    protected $guarded = ['id'];

    public function details(): HasMany
    {
        return $this->hasMany(SkpdlbDetail::class, 'skpdlb', 'no_skpdlb');
    }
}
