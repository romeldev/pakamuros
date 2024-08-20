<?php

namespace Modules\SISPRO\Models\Maestra;

use App\Models\ModelSISPRO;

class EstadoPaquete extends ModelSISPRO
{
    protected $table = 'm_estados_paquetes';

    protected $primaryKey =  'IdEstado';
    
    const LOCAL = -1; // Registrado Localmente aun no se envia al servicio web #registrarFua
    const REGISTRADO = 0;
    const ENVIADO = 1;

    const PROCESANDO = 2;
    const ERROR = 3;
    const FINALIZADO = 4;
    const NO_ENCONTRADO = 5;


    protected $fillable = [
        'Descripcion',
        'Color',
        'Local',
    ];

    protected $casts = [
        'Local' => 'boolean',
    ];
}
