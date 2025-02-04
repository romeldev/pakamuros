<?php

namespace Modules\Auth\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class UserReporteResource extends JsonResource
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
            'IdReporte' => $this->idReporte,
            'Reporte' => $this->Reporte,
            'Modulo' => $this->MODULO,
            'IdMenuReporte' => strtoupper($this->id_MenuReporte),
        ];
    }
}
