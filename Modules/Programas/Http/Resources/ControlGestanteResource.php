<?php

namespace Modules\Programas\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ControlGestanteResource extends JsonResource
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
            'IdControl' => $this->IdControl,
            'NroControl' => $this->NroControl,
            'Filiacion' => $this->Filiacion,
            'GestacionAnterior' => $this->GestacionAnterior,
            'AntecedentesFamiliares' => $this->AntecedentesFamiliares,
            'AntecedentesPersonales' => $this->AntecedentesPersonales,
            'AntecedentesObstetricos' => $this->AntecedentesObstetricos,
            'VacunasPrevias' => $this->VacunasPrevias,
            'PesoTalla' => $this->PesoTalla,
            'Antitetanica' => $this->Antitetanica,
            'TipoSangre' => $this->TipoSangre,
            'FumaDrogas' => $this->FumaDrogas,
            'Fum' => $this->Fum,
            'Hosp' => $this->Hosp,
            'Emer' => $this->Emer,
            'VioGen' => $this->VioGen,
            'ExamenFisico' => $this->ExamenFisico,
            'ExamenesLab' => $this->ExamenesLab,
            'ControlPrenatal' => $this->ControlPrenatal,
        ];
    }
}
