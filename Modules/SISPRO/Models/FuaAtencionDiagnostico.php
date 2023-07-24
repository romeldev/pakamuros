<?php

namespace Modules\SISPRO\Models;

use App\Models\ModelSISPRO;
use App\SIGH\Models\Common\DiagnosticoV;
use Modules\SISPRO\Models\Maestra\Diagnostico;

class FuaAtencionDiagnostico extends ModelSISPRO {

    protected $table = 'fua_atenciones_diagnosticos';

    protected $primaryKey =  null;

    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = [
        'IdFuaAtencion',
        'CodigoDx',
        'NumeroDx',
        'TipoIE',
        'TipoDPR',
    ];

    protected $casts = [
        'IdFuaAtencion' => 'integer',
    ];

    public function getCodigoDPRAttribute()
    {
        switch($this->TipoDPR){
            case 'D':
                return 1;
            case 'P':
                return 2;
            case 'R':
                return 4;
            default:
                throw new \Exception("TipoDPR no definido");
        }
    }

    public function fuaAtencion()
    {
        return $this->belongsTo(FuaAtencion::class, 'IdFuaAtencion', 'IdFuaAtencion');
    }

    public function diagnosticoV()
    {
        return $this->belongsTo(DiagnosticoV::class, 'CodigoDx', 'CodigoSis');
    }
    public function diagnostico()
    {
        return $this->belongsTo(Diagnostico::class, 'CodigoDx', 'Codigo')->withDefault();
    }

    public function getTramaAttribute()
    {
        $trama = new GeneradorTrama('Diagnosticos');

        // 1. Id de la atención a la que pertenece
        $trama->setValue(1, $this->IdFuaAtencion);

        // 2. Código del diagnóstico
        $trama->setValue(2, $this->CodigoDx);

        // 3. Número correlativo del diagnóstico
        $trama->setValue(3, $this->NumeroDx);

        // 4. Tipo según el movimiento
        $trama->setValue(4, $this->TipoIE);

        // 5. Tipo de diagnóstico
        $trama->setValue(5, $this->CodigoDPR);

        $parts = $trama->getParts();

        return implode('|', $parts);
    }
}
