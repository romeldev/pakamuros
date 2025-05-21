<?php

namespace Modules\His\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\CentroQuirurgico\Http\Resources\FirmaResource;

class ProgramacionMedicaResource extends JsonResource
{

    public function toArray($request)
    {   
       
        return [
            'value'             => $this->IdProgramacion,
            'text'              => $this->Servicios->Nombre.' ['.$this->HoraInicio.' - '.$this->HoraFinProgramacion.' ]',
            'IdProgramacion'    => $this->IdProgramacion,
            'IdMedico'          => $this->IdMedico,
            'HoraInicio'        => $this->HoraInicio,
            'HoraFin'           => $this->HoraFin,
            'HoraFinProgramacion' => $this->HoraFinProgramacion,
            'Servicio'          => $this->Servicios->Nombre,
            'Firma'             => FirmaResource::make($this->FirmaHojaHis),

        ];
    }
}
