<?php

namespace Modules\SISPRO\Models;

use App\Models\ModelSISPRO;
use App\SIGH\Models\Common\DiagnosticoV;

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

    public function getTipoDPR2Attribute()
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

    public function diagnostico()
    {
        return $this->belongsTo(DiagnosticoV::class, 'CodigoDx', 'codigoCIEsinPto');
    }

    public function getTramaAttribute()
    {
        $data = [
            $this->IdFuaAtencion,
            $this->CodigoDx,
            $this->NumeroDx,
            $this->TipoIE,
            $this->TipoDPR,
        ];

        return implode('|', $data);
    }
}
