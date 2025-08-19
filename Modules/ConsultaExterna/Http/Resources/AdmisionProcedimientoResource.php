<?php

namespace Modules\ConsultaExterna\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AdmisionProcedimientoResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {   
        $producto = $this->Producto;
        return [
            'IdProducto' => $this->IdProducto,
            'Nombre' => $producto->Codigo.' '.$producto->Nombre,
            'IdDiagnostico' => $this->IdDiagnostico,
            'Cantidad' => $this->CantidadSolicitada,
            'Precio' => $this->Precio,

        ];
    }
}
