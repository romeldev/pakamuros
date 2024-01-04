<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Parametros extends ModelSIGH
{
    protected $table = 'Parametros';

    protected $primaryKey = 'IdParametro';

    protected $casts = [
        'ValorFloat'   => 'float',
        'ValorInt'     => 'integer',
    ];

    public function scopeGetValues($query, array $parametros)
    {
        return $query->whereIn('IdParametro', $parametros)->get();
    }
}
