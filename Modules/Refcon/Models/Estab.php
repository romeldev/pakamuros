<?php

namespace Modules\Refcon\Models;

use App\Models\ModelBase;

class Estab extends ModelBase {

    protected $table = 'RefEstabs';

    protected $primaryKey = 'IdEstab';

    public $timestamps = false;

    protected $fillable = [
        'IdRegistro',
        'NombreEstablecimiento',
        'UbigueoEstablecimiento',
        'CodigoDisa',
        'Disa',
        'CodigoRed',
        'Red',
        'CodigoMicroRed',
        'MicroRed',
        'CodigoUnico',
        'CodigoSector',
        'DescripcionSector',
        'Departamento',
        'Provincia',
        'Distrito',
        'CategoriaEstablecimiento',
    ];

    protected $casts = [ ];
}

