<?php

namespace App\SIGH\Models\Common;

use App\Models\ModelBase;

class TmpCatalogoProductoFarmaceutico extends ModelBase {

    protected $table = 'tmp_catalogo_productos_farmaceuticos';

    protected $fillable = [
        'cod_sismed',
        'codigo_siga',
        'codigo_atc',
        'cod_unspsc',
        'descripcion_sismed',
        'concentracion',
        'forma_farmaceutica',
        'presentacion',
        'tipo',
        'peti2015',
        'peti2012',
        'peti2010',
        'venta',
        'estado',
        'registro_sanitario',
        'descripcion_siga',
        'unidad_medida_siga',
        'grupo',
        'programas',
    ];
}
