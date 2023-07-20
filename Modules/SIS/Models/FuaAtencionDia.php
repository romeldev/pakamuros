<?php

namespace Modules\SIS\Models;

use App\SIGH\Models\Common\ModelEXT;

class FuaAtencionDia extends ModelEXT {

    protected $table = 'SisFuaAtencionDIA';

    protected $primaryKey =  'id';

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
