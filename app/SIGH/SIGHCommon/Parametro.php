<?php

namespace App\SIGH\SIGHCommon;

use App\Models\ModelSIGH;

class Parametro extends ModelSIGH {

    protected $table = 'parametros';

    protected $primaryKey = 'IdParametro';

    protected $fillable = [
        'Tipo',
        'Codigo',
        'ValorTexto',
        'ValorInt',
        'ValorFloat',
        'Descripcion',
        'Grupo',
    ];

    protected $casts = [
        'ValorInt' => 'integer',
    ];


    public static function select($IdParametro, $print=false)
    {
        $parametro = Parametro::find($IdParametro);

        if($print){
            dd($parametro->toArray());
        }
        return $parametro? strtoupper($parametro->ValorTexto): null;
    }
}
