<?php

namespace Modules\Common\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ServicioTuaResource extends JsonResource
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
            'IdServicio' => $this->IdServicio,
            'Nombre' => $this->Nombre,
            'IdAgrupacionServicio' => $this->IdAgrupacionServicio,
            'NombreAgrupacion' => $this->NombreAgrupacion,
            //trasformar la hora a formato H:i
            'Hora' => $this->Hora ? $this->Hora->format('H:i') : null,
        ];
    }
}
