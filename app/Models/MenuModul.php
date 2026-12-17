<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuModul extends Model
{
    protected $table = 'menu_modul';
    protected $primaryKey = 'id_modul';

    public const CREATED_AT = 'created';
    public const UPDATED_AT = 'modified';

    protected $guarded = ['id_modul'];

    public function codes(): array
    {
        return array_values(array_unique(array_filter(explode('|', (string) $this->menu))));
    }
}
