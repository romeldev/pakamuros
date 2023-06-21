<?php

namespace Modules\CentroQuirurgico\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SOPProgramacionCabFormResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id'            => $this->id,
            'fecha'         => $this->fecha->format('Y-m-d'),
            'fecha_texto'   => $this->fecha->format('d-m-Y'),
            'turnos'        => $this->turnos->map(function ($item){
                return [
                    'turno_id'      => $item->id,
                    'empleado_id'   => (int)$item->pivot->empleado_id,
                ];
            })
        ];
    }
}
