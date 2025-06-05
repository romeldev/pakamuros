<?php

namespace Modules\Imagenologia\Models;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\AtencionDiagnostico;
use App\SIGH\Models\Maestra\ClasificacionDx;
use Carbon\Carbon;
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

    public function deleteEgresoImagenologia()
    {
        $this->FechaEgreso = null;
        $this->HoraEgreso = null;
        $this->save();

        $this->DatosAdicionales->IdTipoReferenciaDestino = null;
        $this->DatosAdicionales->IdEstablecimientoDestino = null;
        $this->DatosAdicionales->NroReferenciaDestino = null;
        $this->DatosAdicionales->save();

        $this->deleteInformeProcedimiento();
    }

    public function saveEgresoImagenologia($request)
    {
        $fechaHoraEgreso = Carbon::parse($request->FechaHoraEgreso);
        $this->FechaEgreso = $fechaHoraEgreso->format('Y-m-d');
        $this->HoraEgreso = $fechaHoraEgreso->format('H:i');
        $this->IdMedicoEgreso = $this->IdMedicoIngreso;
        $this->IdServicioEgreso = $this->IdServicioIngreso;
        $this->IdDestinoAtencion = $request->IdDestinoAtencion;
        $this->IdCondicionAlta = $request->IdCondicionAlta;
        $this->save();

        if (in_array($this->DestinoAtencion->Codigo, ['I'])) {
            $this->DatosAdicionales->ProximaCita = $request->ProximaCita;
            $this->DatosAdicionales->save();
        }

        $this->AtencionCe->NroHistoriaClinica = $this->Paciente->NroHistoriaClinica;
        $this->AtencionCe->CitaObservaciones = $request->Observaciones;
        $this->AtencionCe->save();

        // Guardar condicion el paciente
        $this->saveCondicionPaciente();

        $this->saveProcedimientosDatosAdicionales($request);

        $this->saveInformeProcedimiento();
    }

}