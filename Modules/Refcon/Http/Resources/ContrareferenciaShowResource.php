<?php

namespace Modules\Refcon\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ContrareferenciaShowResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'IdSolicitud' => $this->IdSolicitud,
            'IdAtencion' => $this->IdAtencion,
            'IdCuenta' => $this->Atencion->IdCuenta,
            'IdTipoRegistro' => $this->IdTipoRegistro,
            'IdTipoAtencion' => $this->IdTipoAtencion,
            'IdTipoEnvio' => $this->IdTipoEnvio,
            'FechaRegistro' => $this->FechaRegistro,
            'IdEstabOrigen' => $this->IdEstabOrigen,
            'IdEstabDestino' => $this->IdEstabDestino,
            'IdServicioOrigen' => $this->IdServicioOrigen,
            'IdServicioDestino' => $this->IdServicioDestino,
            'IdEspecialidad' => $this->IdEspecialidad,
            'IdCondicionPacienteCon' => $this->IdCondicionPacienteCon,
            'IdCalificacionReferencia' => $this->IdCalificacionReferencia,
            'CalificacionReferenciaComentario' => $this->CalificacionReferenciaComentario,
            'DescEstabOrigen' => $this->EstabOrigen->Nombre,
            'DescEstabDestino' => $this->EstabDestino->Nombre,
            'DescServicioOrigen' => $this->DescServicioOrigen,
            'DescServicioDestino' => $this->DescServicioDestino,
            'Recomendaciones' => $this->Recomendaciones,
            'NotasObs' => $this->NotasObs,
            'IdReferencia' => $this->IdReferencia,
            'NroReferencia' => $this->NroReferencia,

            "Cita" => new SolicitudCitaResource($this->SolicitudCita),

            "Responsable" => new SolicitudResponsableResource($this->SolicitudResponsable),

            "Paciente" => new SolicitudPacienteResource($this->SolicitudPaciente),

            "Diagnosticos" => SolicitudDiagnosticoResource::collection($this->SolicitudDiagnosticos),

            "Tratamientos" => SolicitudTratamientoResource::collection($this->SolicitudTratamientos),

            "Transportes" => $this->SolicitudTransportes->pluck('IdTipoTransporte'),

            'Enviado' => $this->FechaEnvio? $this->FechaEnvio->format('d/m/Y H:i'): null,
            'Estado' => $this->Estado,
            'UuidDocumento' => $this->Documento->Uuid,
            'IdDocumento' => $this->Documento->IdDocumento,
            'TieneFirmas' => $this->Documento->TieneFirmas,
        ];
    }
}
