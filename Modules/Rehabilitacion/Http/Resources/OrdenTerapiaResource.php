<?php

namespace Modules\Rehabilitacion\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class OrdenTerapiaResource extends JsonResource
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
            'IdOrdenTerapia' => $this->IdOrdenTerapia,
            'Estado' => $this->Estado,
            'IdAtencion' => $this->IdAtencion,
            'IdServicio' => $this->IdServicio,
            'IdMedico' => $this->IdMedico,
            'Fecha' => $this->Fecha,
            'Indicaciones' => $this->Indicaciones,
            'IdTerapia' => $this->IdTerapia,
            'Cantidad' => $this->Cantidad,
            'Frecuencia' => $this->Frecuencia,

            'Terapia' => $this->Terapia->Descripcion,
            'EstadoText' => $this->EstadoText,

            'Procedimientos' => $this->Procedimientos->map(function($item){
                return [
                    'IdProcedimiento' => $item->IdProcedimiento,
                    'Codigo' => $item->Codigo,
                    'Descripcion' => $item->Descripcion,
                    'Precio' => $item->pivot->Precio,
                    'Indicaciones' => $item->pivot->Indicaciones,
                ];
            }),
        ];
    }
}
