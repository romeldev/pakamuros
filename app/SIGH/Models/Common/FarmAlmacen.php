<?php

namespace App\SIGH\Models\Common;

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

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->idAlmacen,
                'text'  => $item->descripcion,
            ];
        });
    }
}
