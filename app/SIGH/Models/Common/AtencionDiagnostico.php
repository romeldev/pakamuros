<?php

namespace App\SIGH\Models\Common;

use App\Models\ModelSIGH;
use App\SIGH\Models\Maestra\ClasificacionDx;
use App\SIGH\Models\Maestra\OrdenDx;
use App\SIGH\Models\Maestra\SubClasificacionDx;

class AtencionDiagnostico extends ModelSIGH {

    protected $table = 'AtencionesDiagnosticos';

    protected $primaryKey = 'IdAtencionDiagnostico';

    protected $fillable = [
        'IdAtencion',
        'IdClasificacionDx',
        'IdDiagnostico',
        'IdSubclasificacionDx',
        'labConfHIS',
        'GrupoHIS',
        'SubGrupoHIS',
        'idordenDx',
    ];

    protected $casts = [
        'IdAtencion' => 'integer',
        'IdClasificacionDx' => 'integer',
        'IdDiagnostico' => 'integer',
        'IdSubclasificacionDx' => 'integer',
        'idordenDx' => 'integer',
    ];

    protected $attributes = [
        'GrupoHIS' => 0,
        'SubGrupoHIS' => 0,
    ];

    public function diagnostico()
    {
        return $this->belongsTo(Diagnostico::class, 'IdDiagnostico', 'IdDiagnostico')->withDefault();
    }

    public function subClasificacionDx()
    {
        return $this->belongsTo(SubClasificacionDx::class, 'IdSubclasificacionDx', 'IdSubclasificacionDx')->withDefault();
    }

    public function clasificacionDx()
    {
        return $this->belongsTo(ClasificacionDx::class, 'IdClasificacionDx', 'IdClasificacionDx')->withDefault();
    }

    public function ordenDx()
    {
        return $this->belongsTo(OrdenDx::class, 'idordenDx', 'IdOrdenDx')->withDefault();
    }

    public function getTipoIEAttribute()
    {
        if( in_array($this->IdClasificacionDx, [ClasificacionDx::ATENCION_CONSULTA_EXTERNA, ClasificacionDx::INGRESO_HOSPITALIZACION_EMERGENCIA])){
            return 'I';
        }else if(in_array($this->IdClasificacionDx, [ClasificacionDx::EGRESO_HOSPITALIZACION_EMERGENCIA])) {
            return 'E';
        }

        return null;
    }
}
