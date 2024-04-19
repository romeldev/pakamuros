<?php

namespace Modules\Refcon\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ContrareferenciaResource extends JsonResource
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
            'Registro' => $this->FechaRegistro->format('d/m/Y H:i'),
            'Enviado' => $this->FechaEnvio? $this->FechaEnvio->format('d/m/Y H:i'): null,
            'EstabDestino' => $this->EstabDestino->Nombre,
            'ServicioDestino' => $this->DescServicioDestino,
            'Paciente' => $this->SolicitudPaciente->ApellidosNombres,
            'Edad' => $this->EdadDetail,
            'Responsable' => $this->SolicitudResponsable->ApellidosNombres,
            'IdSolicitud' => $this->IdSolicitud,
            'Condicion' => $this->CondicionPacienteCon->Descripcion,
            'Calificacion' => $this->CalificacionReferencia->Descripcion,
            'Estado' => $this->Estado,
            'NroContrareferencia' => $this->NroContrareferencia,
        ];
    }
}
