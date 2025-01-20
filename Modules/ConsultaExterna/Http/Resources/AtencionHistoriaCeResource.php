<?php

namespace Modules\ConsultaExterna\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AtencionHistoriaCeResource extends JsonResource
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
            'IdDoc' => $this->ReporteHistoriaCe->IdDoc,
            'IsSigned' => !!$this->ReporteHistoriaCe->Firmado,
            'IdCuenta' => $this->IdCuenta,
        ];
    }
}
