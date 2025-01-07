<?php

namespace Modules\SISPRO\Models;

use App\Models\ModelSISPRO;
use App\SIGH\Models\Common\DiagnosticoV;
use Modules\SISPRO\Models\Maestra\Diagnostico;

class FuaDiagnostico extends ModelSISPRO {

    protected $table = 'fuas_diagnosticos';

    protected $primaryKey =  null;

    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = [
        'IdFua',
        'CodigoDx',
        'NumeroDx',
        'TipoIE',
        'TipoDPR',
    ];

    protected $casts = [
        'IdFua' => 'integer',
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

    public function fua()
    {
        return $this->belongsTo(Fua::class, 'IdFua', 'IdFua');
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
        $trama->setValue(1, $this->IdFua);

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

    public function getTrama()
    {
        // 1. Id de la atención a la que pertenece
        $parts[] =$this->IdFua;
        // 2. Código del diagnóstico
        $parts[] = $this->CodigoDx;
        // 3. Número correlativo del diagnóstico
        $parts[] = $this->NumeroDx;
        // 4. Tipo según el movimiento
        $parts[] = $this->TipoIE;
        // 5. Tipo de diagnóstico
        $parts[] = $this->CodigoDPR;

        return implode('|', $parts);
    }
}
