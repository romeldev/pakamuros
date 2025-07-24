<?php

namespace Modules\Common\Http\Resources\Select;

use Illuminate\Http\Resources\Json\JsonResource;

class ProcedimientosResource extends JsonResource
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
            'IdProducto' => $this->IdProducto,
            'Codigo' => $this->Codigo,
            'Nombre' => $this->Nombre,
            'Precio' => $this->precios
                ->where('IdTipoFinanciamiento', $request->IdTipoFinanciamiento)
                ->first()->PrecioUnitario ?? null
        ];
    }
}
