<?php

namespace Modules\Epidemio\Http\Resources\Diabetes;
use Illuminate\Http\Resources\Json\JsonResource;

class DatosAdicionalesShowResource extends JsonResource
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
            'IdAdicional' => $this->IdAdicional,
            'IdSeguimiento' => $this->IdSeguimiento,
            'IdMedicoTratante' => $this->IdMedicoTratante,
            'CmpMedicoTratante' => $this->CmpMedicoTratante,
            'IdProfesionalCompleto' => $this->IdProfesionalCompleto,
            'IdColegioProfCompleto' => $this->IdColegioProfCompleto,
            'ColegiaturaProf' => $this->ColegiaturaProf,
            'PuedeEnviar' => $this->PuedeEnviar,
            'Observaciones' => $this->Observaciones,
        ];
    }
}
