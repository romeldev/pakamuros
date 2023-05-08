<?php

namespace Modules\SIS\Models;

use App\SIGH\Models\Common\ModelEXT;

class FuaAtencionIns extends ModelEXT {

    protected $table = 'SisFuaAtencionINS';

    protected $primaryKey =  'id';

    protected $fillable = [
        'idTablaDx',
        'idCuentaAtencion',
        'DxNumero',
        'Codigo',
        'CantidadPrescrita',
        'CantidadEntregada',
        'PrecioUnitario',
        'CabDniUsuarioRegistra',
        'CabFechaFuaPrimeraVez',
        'CabEstado',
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
        'CantidadEntregada' => 'integer',
        'CabCodigoPuntoDigitacion' => 'integer',
        'CabIdentificacionPaquete' => 'integer',
    ];
}
