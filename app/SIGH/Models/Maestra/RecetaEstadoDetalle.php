<?php

namespace App\SIGH\SIGHModels\Maestra;

use App\Models\ModelSIGH;

class RecetaEstadoDetalle extends ModelSIGH {

    protected $table = 'RecetaEstadosDetalle';

    protected $primaryKey = 'idEstadoDetalle';

    protected $fillable = [
        'Estado',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->idEstadoDetalle,
                'text'  => $item->Estado
            ];
        });
    }

}
