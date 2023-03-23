<?php

namespace Modules\Emergencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class EstanciaEvolucionResource extends JsonResource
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
            'IdSecuencia' => $this->Secuencia,
            'IdServicio' => $this->IdServicio,
            'FechaHoraOcupacion' => $this->FechaHoraOcupacion,

            'Servicio' => $this->Servicio->Nombre,
            'Evoluciones' => $this->Evoluciones->map(function($evolucion){
                return [
                    'IdEvolucion' => $evolucion->IdEvolucion,
                    'IdMedico' => $evolucion->IdMedico,
                    'Fecha' => $evolucion->Fecha,
                    'Medico' => $evolucion->Medico->Empleado->ApellidosNombres,
                ];
            }),
        ];
    }
}
