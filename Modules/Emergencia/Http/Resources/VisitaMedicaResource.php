<?php

namespace Modules\Emergencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class VisitaMedicaResource extends JsonResource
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
            'IdVisitaMedica' => $this->IdVisitaMedica,
            'IdAtencion' => $this->IdAtencion,
            'IdEstancia' => $this->IdEstancia,
            'IdServicio' => $this->IdServicio,
            'IdMedico' => $this->IdMedico,
            'Fecha' => $this->Fecha,
            
            'Evolucion' => $this->Evolucion,
            'Subjetivo' => $this->Subjetivo,
            'Apreciacion' => $this->Apreciacion,
            'Plan' => $this->Plan,
            'Objetivo' => $this->Objetivo,

            'EFGeneral' => $this->EFGeneral,
            'EFRespiratorio' => $this->EFRespiratorio,
            'EFCardiovascular' => $this->EFCardiovascular,
            'EFAbdomen' => $this->EFAbdomen,
            'EFNeurologico' => $this->EFNeurologico,
            'EFGenitouterino' => $this->EFGenitouterino,
            'EFLocomotor' => $this->EFLocomotor,
            'Otros' => $this->Otros,

            // RELACIONES
            'Servicio' => $this->servicio->Nombre,
            'Medico' => $this->medico->empleado->ApellidosNombres,
        ];
    }
}
