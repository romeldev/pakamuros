<?php

namespace Modules\Emergencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class InterconsultaResource extends JsonResource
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
            'IdInterconsulta' => $this->IdInterconsulta,
            'Estado' => $this->Estado,
            'IdAtencion' => $this->IdAtencion,
            'IdEstancia' => $this->IdEstancia,
            'IdServicioSolicita' => $this->IdServicioSolicita,
            'IdMedicoSolicita' => $this->IdMedicoSolicita,
            'IdServicio' => $this->IdServicio,
            'IdMedico' => $this->IdMedico,
            'MotivoSolicitud' => $this->MotivoSolicitud,
            'MotivoRespuesta' => $this->MotivoRespuesta,
            'FechaSolicitud' => $this->FechaSolicitud,
            'FechaRespuesta' => $this->FechaRespuesta,
            'Consulta' => $this->Consulta,

            // RELACIONES
            'Atencion' => $this->Atencion,
            'Estancia' => $this->Estancia,
            'ServicioSolicita' => $this->ServicioSolicita,
            'MedicoSolicita' => $this->MedicoSolicita,
            'Servicio' => $this->Servicio,
        ];
    }
}
