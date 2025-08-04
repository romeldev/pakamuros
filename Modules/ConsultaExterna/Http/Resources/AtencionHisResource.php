<?php

namespace Modules\ConsultaExterna\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\His\Http\Resources\DocResource;

class AtencionHisResource extends JsonResource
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
            'Id' => $this->Id,
            'IdCitaMinsa' => $this->IdCitaMinsa,
            'IsSent' => $this->IsSent,
            'Estado' => $this->Estado->only([
                'Id',
                'Descripcion',
                'Color',
            ]),
            'Doc' => DocResource::make($this->Atencion->Cita->Programacion->DocHojaHis),
        ];
    }
}
