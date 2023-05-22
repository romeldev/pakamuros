<?php

namespace App\SIGH\Models\SIS;

use App\SIGH\Models\Common\ModelEXT;

class SisFuaAtencionINS extends ModelEXT {

    protected $table = 'SisFuaAtencionINS';

    protected $primaryKey = 'id';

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
