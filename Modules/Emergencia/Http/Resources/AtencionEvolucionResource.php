<?php

namespace Modules\Emergencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AtencionEvolucionResource extends JsonResource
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
            'IdEvolucion' => $this->IdEvolucion,
            'IdServicio' => $this->IdServicio,
            'IdMedico' => $this->IdMedico,
            'Fecha' => $this->Fecha,
            'SecuenciaEstancia' => $this->SecuenciaEstancia,

            // (new)
            'Evolucion' => $this->Evolucion,
            'Subjetivo' => $this->Subjetivo,
            'Apreciacion' => $this->Apreciacion,
            'Plan' => $this->Plan,
            'EFGeneral' => $this->EFGeneral,
            'EFRespiratorio' => $this->EFRespiratorio,
            'EFCardiovascular' => $this->EFCardiovascular,
            'EFAbdomen' => $this->EFAbdomen,
            'EFNeurologico' => $this->EFNeurologico,
            'EFGenitourinario' => $this->EFGenitourinario,
            'EFLocomotor' => $this->EFLocomotor,
            'Otros' => $this->Otros,
            'Prescripcion' => $this->Prescripcion,

            // RELACIONES
            'Servicio' => $this->Servicio->Nombre,
            'Medico' => $this->Medico->Empleado->ApellidosNombres,
        ];
    }
}
