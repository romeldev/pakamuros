<?php

namespace Modules\Epidemio\Http\Resources\Diabetes;
use Illuminate\Http\Resources\Json\JsonResource;

class TratamientoShowResource extends JsonResource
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
            'IdTratamiento' => $this->IdTratamiento,
            'IdSeguimiento' => $this->IdSeguimiento,
            'TratamientoNoMed' => $this->TratamientoNoMed,
            'Metformina' => $this->Metformina,
            'Sulfolinurea' => $this->Sulfolinurea,
            'InhibidoresDPP4' => $this->InhibidoresDPP4,
            'InsulinaHuman' => $this->InsulinaHuman,
            'InsulinaAnalogas' => $this->InsulinaAnalogas,
            'Glargina100' => $this->Glargina100,
            'Glargina300' => $this->Glargina300,
            'Lyspro' => $this->Lyspro,
            'Glusilina' => $this->Glusilina,
            'Aspart' => $this->Aspart,
            'Deglude' => $this->Deglude,
            'Glitazonas' => $this->Glitazonas,
            'Glifozinas' => $this->Glifozinas,
            'Agonistas' => $this->Agonistas,
            'OtroTratamiento' => $this->OtroTratamiento,
            'TiempoAnios' => $this->TiempoAnios,
            'TiempoMeses' => $this->TiempoMeses,
            'Educacion' => $this->Educacion ?? 2,
            'IdIndicador' => $this->IdIndicador,
        ];
    }
}
