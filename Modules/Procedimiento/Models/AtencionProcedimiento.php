<?php

namespace Modules\Procedimiento\Models;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\AtencionDiagnostico;
use App\SIGH\Models\Maestra\ClasificacionDx;
use Carbon\Carbon;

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