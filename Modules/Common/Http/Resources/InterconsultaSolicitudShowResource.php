<?php

namespace Modules\Common\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class InterconsultaSolicitudShowResource extends JsonResource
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
            'IdPaciente' => $this->IdPaciente,
            'Fecha' => $this->FechaSolicitud,

            'Edad' => $this->EdadSolicitud,
            'Sexo' => $this->Paciente->Sexo->Descripcion,
            'Historia' => $this->Paciente->NumeroHistoria,
            'IdFuenteFinanciamiento' => $this->Atencion->FuenteFinanciamiento->IdFuenteFinanciamiento,
            'FuenteFinanciamiento' => $this->Atencion->FuenteFinanciamiento->Descripcion,
            'Servicio' => $this->Servicio->Nombre,
            'IdTipoServicio' => $this->Servicio->IdTipoServicio,
        ];
    }
}
