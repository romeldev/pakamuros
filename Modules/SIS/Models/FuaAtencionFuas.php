<?php

namespace Modules\SIS\Models;

use App\SIGH\Models\Common\ModelEXT;

class FuaAtencionFuas extends ModelEXT {

    protected $table = 'SisFuaAtencionFUAS';

    protected $primaryKey =  null;

    public $incrementing = false;

    protected $fillable = [
        'idCuentaAtencion',
        'DxNumero',
        'DxTipoIE',
        'DxCodigo',
        'DxTipoDPR',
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
        'idCuentaAtencion' => 'integer',
        'DxNumero' => 'integer',
        'CabCodigoPuntoDigitacion' => 'integer',
        'CabIdentificacionPaquete' => 'integer',
    ];
}
