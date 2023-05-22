<?php

namespace Modules\SIS\Models;

use App\SIGH\Models\Common\Diagnostico;
use App\SIGH\Models\Common\DiagnosticoV;
use App\SIGH\Models\Common\ModelEXT;
use Illuminate\Support\Facades\DB;

class FuaAtencionDia extends ModelEXT {

    protected $table = 'SIGH_EXTERNA.dbo.SisFuaAtencionDIA';

    protected $primaryKey =  'id';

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

    public function diagnostico()
    {
        return $this->belongsTo(DiagnosticoV::class, 'DxCodigo', 'codigoCIEsinPto')->withDefault();
    }
}
