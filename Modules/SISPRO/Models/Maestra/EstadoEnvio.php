<?php

namespace Modules\SISPRO\Models\Maestra;

use App\Models\ModelSISPRO;

class EstadoEnvio extends ModelSISPRO
{
    protected $table = 'm_estados_envios';

    protected $primaryKey =  'IdEstado';

    const PENDIENTE = -1;
    const DATOS_EXITOSOS = 0;
    const ERROR_FUNCIONAL = 1;
    const NO_TIENE_PERMISOS = 15;
    const HEADER_INVALIDO = 100;

    protected $fillable = [
        'Descripcion',
        'Color',
        'Local',
    ];

    protected $casts = [
        'Local' => 'boolean',
    ];
}
