<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class NotaHitung extends Model
{
    protected $table = 'nota_hitung';
    public const CREATED_AT = 'created';
    public const UPDATED_AT = 'modified';
    protected $guarded = ['id'];

    public function children(): HasMany
    {
        return $this->hasMany(NhpChild::class, 'no_nota', 'no_nota');
    }
}
