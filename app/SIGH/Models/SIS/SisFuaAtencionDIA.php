<?php

namespace App\SIGH\Models\SIS;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\ModelEXT;

class SisFuaAtencionDIA extends ModelEXT {

    protected $table = 'SisFuaAtencionDIA';

    protected $primaryKey = 'id';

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
    ];

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'idCuentaAtencion', 'IdCuentaAtencion');
    }

    public function fuaAtencion()
    {
        return $this->belongsTo(SISFuaAtencion::class, 'idCuentaAtencion', 'idCuentaAtencion');
    }
}
