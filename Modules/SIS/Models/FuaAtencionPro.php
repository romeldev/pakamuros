<?php

namespace Modules\SIS\Models;

use App\SIGH\Models\Common\ModelEXT;
use App\SIGH\Models\Facturacion\CatalogoServicio;
use Awobaz\Compoships\Database\Eloquent\Relations\BelongsTo;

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

    public function producto()
    {
        return $this->belongsTo(CatalogoServicio::class, 'Codigo', 'Codigo')->withDefault();
    }
}
