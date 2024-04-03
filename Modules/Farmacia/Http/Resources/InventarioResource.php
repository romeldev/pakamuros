<?php

namespace Modules\Common\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;


class InventarioResource extends JsonResource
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
            'idInventario' => $this->idInventario,
            //'IdTipoServicio' => $this->IdTipoServicio,
            'idAlmacen' => $this->idAlmacen,
            'numeroInventario' => $this->numeroInventario,
            'FechaCierre' => $this->FechaCierre,
            'FechaCreacion' => $this->FechaCreacion,
            'FechaModificacion' => $this->FechaModificacion,
            'idEstadoInventario' => $this->idEstadoInventario,
            'idUsuario' => $this->idUsuario,
            'idTipoInventario' => $this->idTipoInventario,

           
        ];
    }
}
