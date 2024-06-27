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

    public static function findKey($key)
    {
        $parts = explode('.', $key);
        $param = Parametros::where('Tipo', $parts[0])->where('Codigo', $parts[1])->first();
        return $param? $param->ValorTexto: null;
    }
}
