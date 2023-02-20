<?php

namespace Modules\Emergencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ConsultaEmergenciaResource extends JsonResource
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
            'IdAtencionEmergencia' => $this->IdAtencionEmergencia,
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
            'Otros' => $this->Otros,
            'Evolucion' => $this->Evolucion,

            'IdMedico' => $this->IdMedico,
            'IdEvolucion' => $this->IdEvolucion,
            'FechaRegistro' => $this->FechaRegistro,
            // 'TieneFechaRegistro' => !!$this->FechaRegistro,
        ];
    }
}
