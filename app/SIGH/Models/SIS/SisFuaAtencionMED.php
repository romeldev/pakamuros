<?php

namespace App\SIGH\Models\SIS;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\ModelEXT;

class SisFuaAtencionMED extends ModelEXT {

    protected $table = 'SisFuaAtencionMED';

    protected $primaryKey = 'id';

    protected $fillable = [
        'idTablaDx',
        'idCuentaAtencion',
        'Codigo',
        'DxNumero',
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
