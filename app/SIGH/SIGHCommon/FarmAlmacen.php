<?php

namespace App\SIGH\SIGHCommon;

use App\Models\ModelSIGH;

class FarmAlmacen extends ModelSIGH {

    protected $table = 'farmAlmacen';

    protected $primaryKey = 'idAlmacen';

    protected $fillable = [
        'descripcion',
        'idTipoLocales',
        'idTipoSuministro',
        'idEstado',
        'codigoSISMED',
        'regenerarDias',
        'regenerarHora',
        'regenerarEstado',
    ];

    protected $casts = [
        'idEstado' => 'integer',
    ];
}