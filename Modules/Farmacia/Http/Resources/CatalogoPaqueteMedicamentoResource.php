<?php

namespace Modules\Farmacia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CatalogoPaqueteMedicamentoResource extends JsonResource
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
            'IdFactPaquete' => $this->idFactPaquete,
            'Codigo' => $this->Codigo,
            'Descripcion' => $this->Descripcion,
            'IdTipoFinanciamiento' => $this->idTipoFinanciamiento,
            // 'FechaCreacion' => $this->FechaCreacion,
            // 'idUsuario' => $this->idUsuario,
            // 'idEstado' => $this->idEstado,
            // 'TipoPaquete' => $this->TipoPaquete,
            'IdPuntoCarga' => $this->IdPuntoCarga,

            'Detalles' => $this->Detalles->map(function($detalle) {
                return [
                    'Cantidad' => $detalle->Cantidad,
                    'Importe' => $detalle->Importe,
                    'Precio' => $detalle->Precio,
                    'IdProducto' => $detalle->idProducto,
                    'Producto' => new CatalogoMedicamentoResource($detalle->Producto),
                ];
            }),
        ];
    }
}
