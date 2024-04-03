<?php

namespace Modules\Common\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ProveedorResource extends JsonResource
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
            'IdProveedor' => $this->idProveedor,
            'RUC' => $this->Ruc,
            'RazonSocial' => $this->RazonSocial,
            'Direccion' => $this->direccion,
            'email' => $this->email,
        ];
    }
}
