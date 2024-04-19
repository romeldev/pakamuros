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
            'IdCondicionPaciente' => $this->IdCondicionPaciente,
            'IdCalificacionReferencia' => $this->IdCalificacionReferencia,
            'CalificacionReferenciaComentario' => $this->CalificacionReferenciaComentario,
            'DescEstabOrigen' => $this->EstabOrigen->Nombre,
            'DescEstabDestino' => $this->EstabDestino->Nombre,
            'DescServicioOrigen' => $this->DescServicioOrigen,
            'DescServicioDestino' => $this->DescServicioDestino,
            'Recomendaciones' => $this->Recomendaciones,
            'NotasObs' => $this->NotasObs,
            'IdReferenciaOrigen' => $this->IdReferenciaOrigen,
            'NroReferenciaOrigen' => $this->NroReferenciaOrigen,

            "Cita" => new SolicitudCitaResource($this->SolicitudCita),

            "Responsable" => new SolicitudResponsableResource($this->SolicitudResponsable),

            "Paciente" => new SolicitudPacienteResource($this->SolicitudPaciente),

            "Diagnosticos" => SolicitudDiagnosticoResource::collection($this->SolicitudDiagnosticos),

            "Tratamientos" => SolicitudTratamientoResource::collection($this->SolicitudTratamientos),

            "Transportes" => $this->SolicitudTransportes->pluck('IdTipoTransporte'),

            // "Cita": {
            //     "IdSiaSis": "14112759",
            //     "IdFinanciador": 2,
            //     "IdTipoSeguro": 1,
            //     "NroSeguro": "2-27824993",
            //     "FechaVenceSeguro": null,
            //     "FechaVencimiento": null
            // },

 
            // "Estado": null,
            // "Enviar": false
        ];
    }
}
