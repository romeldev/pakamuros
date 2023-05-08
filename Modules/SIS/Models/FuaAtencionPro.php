<?php

namespace Modules\SIS\Models;

use App\SIGH\Models\Common\ModelEXT;

class FuaAtencionPro extends ModelEXT {

    protected $table = 'SisFuaAtencionPRO';

    protected $primaryKey =  'id';

    protected $fillable = [
        'idTablaDx',
        'idCuentaAtencion',
        'Codigo',
        'DxNumero',
        'CantidadPrescrita',
        'CantidadEjecutada',
        'PrecioUnitario',
        'CabDniUsuarioRegistra',
        'CabFechaFuaPrimeraVez',
        'CabEstado',
        'Resultado',
        'CabNroEnvioAlSIS',
        'CabCodigoPuntoDigitacion',
        'CabCodigoUDR',
        'FuaDisa',
        'FuaLote',
        'FuaNumero',
        'CabOrigenDelRegistro',
        'CabVersionAplicativo',
        'CabIdentificacionPaquete',
    ];

    protected $casts = [
        'idTablaDx' => 'integer',
        'idCuentaAtencion' => 'integer',
        'DxNumero' => 'integer',
        'CantidadPrescrita' => 'integer',
        'CantidadEjecutada' => 'integer',
        'CabCodigoPuntoDigitacion' => 'integer',
        'CabIdentificacionPaquete' => 'integer',
    ];
}
