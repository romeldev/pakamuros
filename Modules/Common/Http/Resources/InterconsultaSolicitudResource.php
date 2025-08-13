<?php

namespace Modules\Common\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class InterconsultaSolicitudResource extends JsonResource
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
            'IdAtencion' => $this->IdAtencion,
            'IdEvolucion' => $this->IdEvolucion,
            'IdPaciente' => $this->IdPaciente,
            'Fecha' => $this->FechaSolicitud,
            'Estado' => $this->Estado,
            'Servicio' => $this->Servicio->Nombre,
            'Especialidad' => $this->EspecialidadSolicitada->Nombre,
            'Motivo' => $this->MotivoInterconsulta->Descripcion,

            'IdMedicoSolicitado' => $this->MedicoSolicitado->IdMedico,
            'MedicoSolicitado' => $this->MedicoSolicitado->Empleado->ApellidosNombres,
        ];
    }
}
