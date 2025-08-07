<?php

namespace Modules\Procedimiento\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ProcedimientoResource extends JsonResource
{

    public function toArray($request)
    {
        return [
            'IdProducto' => $this->idItem,
            'Codigo' => $this->Producto->Codigo,
            'Descripcion' => $this->Producto->Nombre,
            'IdDiagnostico' => $this->idDiagnostico,
            'CantidadSolicitada' => $this->CantidadPedida,
        ];
    }

}
