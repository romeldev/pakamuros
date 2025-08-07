<?php

namespace App\SIGH\Models\Maestra;

use App\Models\ModelSIGH;

class ClasificacionDx extends ModelSIGH {

    protected $table = 'ClasificacionDiagnosticos';

    protected $primaryKey = 'IdClasificacionDx';

    const ATENCION_CONSULTA_EXTERNA = 1;
    const INGRESO_HOSPITALIZACION_EMERGENCIA = 2;
    const EGRESO_HOSPITALIZACION_EMERGENCIA = 3;
    const EVOLUCION_MEDICA = 7;
    const INTERCONSULTA = 8;
    const EGRESO = 11; // MODULO PROCEDIMIENTOS


    const INGRESO_EMER_HOSP = 2;


    protected $fillable = [
        'Descripcion',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdClasificacionDx,
                'text'  => $item->Descripcion
            ];
        });
    }
}
