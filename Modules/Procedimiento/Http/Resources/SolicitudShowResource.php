<?php

namespace Modules\Procedimiento\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Caja\Models\CajaEstadoComprobante;

class SolicitudShowResource extends JsonResource
{

    public function toArray($request)
    {
        $paciente = $this->Atencion->Paciente;
        $idsDiagnosticos = $this->Detalles->pluck('idDiagnostico');

        $diagnosticosFiltrados = $this->Evolucion->EvolucionDiagnosticos->filter(function ($diagnostico) use ($idsDiagnosticos) {
            return $idsDiagnosticos->contains($diagnostico->IdDiagnostico);
        });

        $generaPago = $this->Atencion->TipoFinanciamiento->GeneraPago == 1;

        return [
            'IdReceta' => $this->idReceta,
            'IdSolicitud' => $this->idReceta,
            'IdTipoServicio' => $this->Atencion->IdTipoServicio,
            'IdFuenteFinanciamiento' => $this->Atencion->idFuenteFinanciamiento,
            'FuenteFinanciamiento' => $this->Atencion->FuenteFinanciamiento->Descripcion,
            'IdPaciente' => $paciente->IdPaciente,
            'ApellidoPaterno' => $paciente->ApellidoPaterno,
            'ApellidoMaterno' => $paciente->ApellidoMaterno,
            'Nombres' => $paciente->Nombres,
            'NroDocumento' => $paciente->NroDocumento,
            'IdServicioSolicita' => $this->idServicioReceta,
            'IdMedicoSolicita' => $this->idMedicoReceta,
            'ServicioSolicita' => $this->Servicio->Nombre,
            'MedicoSolicita' => $this->Medico->Empleado->ApellidosNombres,
            'IdEvolucion' => $this->IdEvolucion,
            'IdAtencion' => $this->Atencion->IdAtencion,
            'Diagnosticos' => DiagnosticoResource::collection($diagnosticosFiltrados),
            'Procedimientos' => ProcedimientoResource::collection($this->Detalles),
            'GeneraPago' => $generaPago,
            'Pagado' => $generaPago ? (optional($this->ComprobantePago)->IdEstadoComprobante == CajaEstadoComprobante::PAGADO ? true : false) : true,
        ];
    }

}
