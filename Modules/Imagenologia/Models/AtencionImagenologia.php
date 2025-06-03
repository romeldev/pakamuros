<?php

namespace Modules\Imagenologia\Models;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\AtencionDiagnostico;
use App\SIGH\Models\Maestra\ClasificacionDx;

class AtencionImagenologia extends Atencion {


    protected static function booted()
    {
        static::addGlobalScope('Imagenologia', function ($query) {
            $query->whereHas('ServicioIngreso', function($q){
                $q->where('EsImagenologia', true);
            });
        });
    }

    public function AtencionSolicitud()
    {
        return $this->belongsTo(Atencion::class, 'IdAtencionV', 'IdAtencion');
    }

    public function DiagnosticosEgreso2()
    {
        return $this->hasMany(AtencionDiagnostico::class, 'IdAtencion', 'IdAtencion')->where('IdClasificacionDx', ClasificacionDx::EGRESO);
    }

}