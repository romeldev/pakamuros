<?php

namespace Modules\Topico\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ReporteTopicoResource extends JsonResource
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
            'IdDoc' => $this->ReporteTopico->IdDoc,
            'IsSigned' => !!$this->ReporteTopico->Firmado,
            'IdCuenta' => $this->IdCuenta,
        ];
    }
}
