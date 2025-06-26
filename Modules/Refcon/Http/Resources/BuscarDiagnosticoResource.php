<?php

namespace Modules\Refcon\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class BuscarDiagnosticoResource extends JsonResource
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
            'IdDiagnostico' => $this->IdDiagnostico,
            'Codigo' => $this->Codigo,
            'CodigoSinPto' => trim($this->codigoCIEsinPto),
            'CodigoSis' => $this->CodigoSis,
            'CodigoHis' => $this->CodigoHis,
            'Descripcion' => $this->Descripcion,
        ];
    }
}
