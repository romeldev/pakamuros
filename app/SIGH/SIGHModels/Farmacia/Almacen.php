<?php

namespace App\SIGH\SIGHModels\Farmacia;

use App\Models\ModelSIGH;

class Almacen extends ModelSIGH {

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
        'idEstado' => 'boolean',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->idAlmacen,
                'text'  => $item->descripcion
            ];
        });
    }

}
