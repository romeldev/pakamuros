<?php

namespace Modules\SISPRO\Models\Maestra;

use App\Models\ModelSISPRO;

class PasoSemaforo extends ModelSISPRO
{
    protected $table = 'pasos_semaforo';

    protected $primaryKey =  'IdPaso';

    const PAQUETE_NO_RECEPCIONADO = -1;
    const PAQUETE_REVISION = 0;
    const PAQUETE_CARGADO_BBDD = 1;
    const VALIDACION_CATALOGO = 2;
    const PAQUETE_CONSOLIDADO_EN_BBDD = 3;
    const APLICACION_REGLAS_CONSISTENCIA = 4;
    const APLICACION_REGLA_VALIDACION = 5;
    const VALORIZACION_BRUTA = 6;

    protected $fillable = [
        'Descripcion',
        'Color',
        'Local',
    ];
}
