<?php

namespace Modules\Refcon\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ReferenciaShowResource extends JsonResource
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
            'CodigoTipoRegistro' => $this->CodigoTipoRegistro,
            'CodigoTipoAtencion' => $this->CodigoTipoAtencion,
            'CodigoTipoEnvio' => $this->CodigoTipoEnvio,
            'FechaRegistro' => $this->FechaRegistro,
            'CodigoIpressOrigen' => $this->CodigoIpressOrigen,
            'CodigoUpssOrigen' => $this->CodigoUpssOrigen,
            'CodigoCondicion' => $this->CodigoCondicion,
            'CodigoMotivo' => $this->CodigoMotivo,
            'MotivoDescripcion' => $this->MotivoDesripcion,
            'CodigoCalificacion' => $this->CodigoCalificacion,
            'CalificacionDescripcion' => $this->CalificacionDescripcion,
            'Recomendaciones' => $this->Recomendaciones,
            'NotasObs' => $this->NotasObs,

            'IdReferenciaOrigen'  => $this->IdReferenciaOrigen,
            'NroReferenciaOrigen'  => $this->NroReferenciaOrigen,
            'CodigoIpressDestino'  => $this->CodigoIpressDestino,
            'CodigoUpssDestino'  => $this->CodigoUpssDestino,
            'CodigoEspecialidad'  => $this->CodigoEspecialidad,

            'IpressDestinoDescripcion' => $this->IpressDestino->Nombre,
            'UpssDestinoDescripcion' => $this->UpssDestino->Descripcion,
            'UpssOrigenDescripcion' => $this->UpssOrigen->Descripcion,

            "Cita" => new SolicitudCitaResource($this->SolicitudCita),
            "ResponsableSolicitud" => new ResponsableSolicitudResource($this->ResponsableSolicitud),
            'ResponsableEstablecimiento' => new ResponsableSolicitudResource($this->ResponsableEstablecimiento),
            'ResponsableAcompania' => new ResponsableSolicitudResource($this->ResponsableAcompania),
            'ResponsableTutor' => new ResponsableSolicitudResource($this->ResponsableTutor),
            "Paciente" => new SolicitudPacienteResource($this->SolicitudPaciente),
            "Diagnosticos" => SolicitudDiagnosticoResource::collection($this->SolicitudDiagnosticos),
            "Tratamientos" => SolicitudTratamientoResource::collection($this->SolicitudTratamientos),
            "Procedimientos" => SolicitudProcedimientoResource::collection($this->SolicitudProcedimientos),
            "Transportes" => $this->SolicitudTransportes->pluck('CodigoTransporte'),
            'TipoServicio' => $this->TipoServicio,
        ];
    }
}
