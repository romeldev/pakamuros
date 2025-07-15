<?php

namespace Modules\Procedimiento\Models;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\AtencionDiagnostico;
use App\SIGH\Models\Maestra\ClasificacionDx;

class AtencionProcedimiento extends Atencion {

    /*protected static function booted()
    {
        static::addGlobalScope('Imagenologia', function ($query) {
            $query->whereHas('ServicioIngreso', function($q){
                $q->where('EsImagenologia', true);
            });
        });
    }*/

    public function AtencionSolicitud()
    {
        return $this->belongsTo(Atencion::class, 'IdAtencionV', 'IdAtencion');
    }

    public function DiagnosticosIngresoProc()
    {
        return $this->hasMany(AtencionDiagnostico::class, 'IdAtencion', 'IdAtencion')->where('IdClasificacionDx', ClasificacionDx::ATENCION_CONSULTA_EXTERNA);
    }

    public function DiagnosticosEgresoProc()
    {
        return $this->hasMany(AtencionDiagnostico::class, 'IdAtencion', 'IdAtencion')->where('IdClasificacionDx', ClasificacionDx::EGRESO);
    }


}