<?php

namespace Modules\His\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ProductividadResource extends JsonResource
{

    public function toArray($request)
    {
        return [
            'Auditor' => $this->UsuarioEnvia->ApellidosNombres ?? 'SIN REGISTRO',
            'Total' => $this->Total,
        ];
    }
}
