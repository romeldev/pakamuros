<?php

namespace App\SIGH\Models\Common;

use App\Models\ModelBase;
use App\SIGH\Models\Maestra\ClasificacionDx;
use App\SIGH\Models\Maestra\OrdenDx;
use App\SIGH\Models\Maestra\SubClasificacionDx;

class EvolucionDiagnostico extends ModelBase {

    protected $table = 'evolucion_diagnosticos';

    protected $primaryKey = 'IdEvolucionDiagnostico';

    public $timestamps = false;

    protected $fillable = [
        'IdEvolucion',
        'IdDiagnostico',
        'IdSubClasificacionDx',
        'IdOrdenDx',
        'IdClasificacionDx',
    ];

    protected $casts = [
        'IdEvolucion' => 'integer',
        'IdAtencion' => 'integer',
        'IdClasificacionDx' => 'integer',
        'IdDiagnostico' => 'integer',
        'IdSubClasificacionDx' => 'integer',
        'IdOrdenDx' => 'integer',
    ];


    public function evolucion()
    {
        return $this->belongsTo(Evolucion::class, 'IdEvolucion', 'IdEvolucion')->withDefault();
    }

    public function diagnostico()
    {
        return $this->belongsTo(Diagnostico::class, 'IdDiagnostico', 'IdDiagnostico')->withDefault();
    }

    public function subClasificacionDx()
    {
        return $this->belongsTo(SubClasificacionDx::class, 'IdSubClasificacionDx', 'IdSubclasificacionDx')->withDefault();
    }

    public function ordenDx()
    {
        return $this->belongsTo(OrdenDx::class, 'IdOrdenDx', 'IdOrdenDx')->withDefault();
    }

    public function getTipoIEAttribute()
    {
        if( in_array($this->IdClasificacionDx, [ClasificacionDx::ATENCION_CONSULTA_EXTERNA, ClasificacionDx::INGRESO_HOSPITALIZACION_EMERGENCIA])){
            return 'I';
        }else if(in_array($this->IdClasificacionDx, [ClasificacionDx::EGRESO_HOSPITALIZACION_EMERGENCIA, ClasificacionDx::EVOLUCION_MEDICA])) {
            return 'E';
        }
        return null;
    }
}
