<?php

namespace Modules\Programacion\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ConsultorioResource extends JsonResource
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
            'IdConsultorio'=>$this->IdConsultorio,
            'Denominacion'=>$this->Denominacion,
            'idServicio'=>$this->idServicio,
            'Color'=>$this->Color,            
        ];
    }
}
