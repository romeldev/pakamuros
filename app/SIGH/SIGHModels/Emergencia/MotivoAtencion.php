<?php

namespace App\SIGH\SIGHModels\Emergencia;

use App\Models\ModelSIGH;

class MotivoAtencion extends ModelSIGH {

    protected $table = 'TiposMotivoAtencionEmergencia';

    protected $primaryKey = 'IdMotivoAtencionEmergencia';

    protected $fillable = [
        'Descripcion',
        'IdPrioridadEmergencia',
        'EstadoReg',
        'IdUsuario',
        'Estacion',
        'FechaReg',
    ];

    protected $casts = [
        'IdPrioridadEmergencia' => 'integer',
        'IdUsuario' => 'integer',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdMotivoAtencionEmergencia,
                'text'  => $item->Descripcion,
                'IdPrioridad' => $item->IdPrioridadEmergencia
            ];
        });
    }
}
