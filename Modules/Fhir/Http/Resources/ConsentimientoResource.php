<?php

namespace Modules\Fhir\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ConsentimientoResource extends JsonResource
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
            'IdConsentimiento' => $this->IdConsentimiento,
            'Tipo' => $this->Tipo,
            'Fecha' => $this->Fecha,
            'IdPaciente' => $this->IdPaciente,
            'IdAtencion' => $this->IdAtencion,
            'IdEmpleado' => $this->IdEmpleado,
            'TipoAutorizante' => $this->TipoAutorizante,
            'IdTipoDocumento' => $this->IdTipoDocumento,
            'NroDocumento' => $this->NroDocumento,
            'Nombres' => $this->Nombres,
            'Apellidos' => $this->Apellidos,
            'Respuesta' => $this->Respuesta,
            'Extra' => $this->Extra,
            'Huella' => $this->Huella,
        ];
    }
}
