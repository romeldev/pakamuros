<?php

namespace Modules\Imagenologia\Models;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\AtencionDiagnostico;
use App\SIGH\Models\Maestra\ClasificacionDx;
use Modules\Firma\Models\Doc;
use Modules\Reporte\Traits\ReporteInformeProcedimiento;

class AtencionImagenologia extends Atencion {

    use ReporteInformeProcedimiento;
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

    public function DiagnosticosIngresoImg()
    {
        return $this->hasMany(AtencionDiagnostico::class, 'IdAtencion', 'IdAtencion')->where('IdClasificacionDx', ClasificacionDx::ATENCION_CONSULTA_EXTERNA);
    }

    public function DiagnosticosEgresoImg()
    {
        return $this->hasMany(AtencionDiagnostico::class, 'IdAtencion', 'IdAtencion')->where('IdClasificacionDx', ClasificacionDx::EGRESO);
    }

    public function AtencionProcedimientoDatosAdicionales()
    {
        return $this->hasOne(AtencionProcedimientosDatosAdicionales::class, 'IdAtencion', 'IdAtencion')->withDefault();
    }

    public function docInformeProcedimiento()
    {
        return $this->hasOne(Doc::class, 'IdReporte', 'IdAtencion')
            ->where('TipoReporte', Doc::INFORME_PROCEDIMIENTO)
            ->withDefault(['TipoReporte' => Doc::INFORME_PROCEDIMIENTO]);
    }


    public function saveProcedimientosDatosAdicionales($request){
        $this->AtencionProcedimientoDatosAdicionales->fill($request->only([
            'DescripcionMotivo',
            'DescripcionProcedimiento',
            'DescripcionResultado',
            'Recomendaciones'
        ]))->save();
    }

}