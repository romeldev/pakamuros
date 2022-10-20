<?php

namespace App\SIGH\SIGHModels\Emergencia;

use App\Models\ModelSIGH;

class TipoPrioridad extends ModelSIGH {

    protected $table = 'TiposPrioridadEmergencia';

    protected $primaryKey = 'IdPrioridadEmergencia';

    protected $fillable = [
        'Descripcion',
        'EstadoReg',
        'IdUsuario',
        'Estacion',
        'FechaReg',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdPrioridadEmergencia,
                'text'  => $item->Descripcion
            ];
        });
    }
}
