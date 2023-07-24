<?php

namespace Modules\SISPRO\Models\Maestra;

use App\Models\ModelSISPRO;

class EstadoPaquete extends ModelSISPRO
{
    protected $table = 'm_estados_paquetes';

    protected $primaryKey =  'IdEstado';

    const LOCAL = -1; // Registrado Localmente aun no se envia al servicio web #registrarFua
    const NO_ENCONTRADO = 0;
    const PROCESANDO = 1;
    const ERROR = 2;
    const FINALIZADO = 3;

    protected $fillable = [
        'Descripcion',
        'Color',
        'Local',
    ];

    protected $casts = [
        'Local' => 'boolean',
    ];
}
