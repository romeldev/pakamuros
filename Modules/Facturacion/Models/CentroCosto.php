<?php

namespace Modules\Facturacion\Models;

use App\Models\ModelSIGH;

class CentroCosto extends ModelSIGH {

    protected $table = 'CentrosCosto';

    protected $primaryKey = 'IdCentroCosto';

    protected $fillable = [
        'Codigo',
        'Descripcion',
        'sec_ejec',
        'abreviado_depend',
        'sede',
        'pliego',
        'tipo_depend',
        'estado',
        'nro_personal',
        'centro_padre',
        'fecha_flag',
        'flag_gf',
        'fecha_alta',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdCentroCosto,
                'text'  => $item->Descripcion,
            ];
        });
    }
}
