<?php

namespace Modules\OAuth\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class UserReportResource extends JsonResource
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
            'id' => $this->idReporte,
            'name' => $this->Reporte,
            'module' => $this->MODULO,
            'menu_id' => strtoupper($this->id_MenuReporte),
        ];
    }
}
