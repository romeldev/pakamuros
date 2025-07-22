<?php

namespace Modules\His\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ProductividadResource extends JsonResource
{

    public function toArray($request)
    {
        return [
            'Auditor' => $this->UsuarioEnvia->ApellidosPrimerNombre ?? 'SIN REGISTRO',
            'Total' => (integer)$this->Total,
        ];
    }
}
