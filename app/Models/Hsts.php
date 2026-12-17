<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Hsts extends Model
{
    protected $table = 'hsts';
    protected $primaryKey = 'nosts';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;
    protected $guarded = [];

    public function details(): HasMany
    {
        return $this->hasMany(Dsts::class, 'nosts', 'nosts');
    }
}
