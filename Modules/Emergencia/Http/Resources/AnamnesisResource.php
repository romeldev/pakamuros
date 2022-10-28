<?php

namespace Modules\Emergencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AnamnesisResource extends JsonResource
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
            'IdAtencion' => $this->IdAtencion,
            'TE' => $this->TE,
            'Motivo' => $this->Motivo,
            'Relato' => $this->Relato,
            'Antecedentes' => $this->Antecedentes,
            'EFGeneral' => $this->EFGeneral,
            'EFRespiratorio' => $this->EFRespiratorio,
            'EFCardiovascular' => $this->EFCardiovascular,
            'EFAbdomen' => $this->EFAbdomen,
            'EFNeurologico' => $this->EFNeurologico,
            'EFGentouriano' => $this->EFGentouriano,
            'EFLocomotor' => $this->EFLocomotor,
            'EFOtros' => $this->Otros,
            'Evolucion' => $this->Evolucion,
        ];
    }
}
