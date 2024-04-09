<?php

namespace Modules\Farmacia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Carbon\Carbon;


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
        $fechaCreacion = Carbon::parse($this->FechaCreacion);

        return [
            'idInventario' => $this->idInventario,
            //'IdTipoServicio' => $this->IdTipoServicio,
           // 'idAlmacen' => $this->idAlmacen,
            'idAlmacen' => $this->almacen->idAlmacen,
            'nombreAlmacen' => $this->almacen->descripcion,
            'numeroInventario' => $this->numeroInventario,
            'FechaCierre' => $this->FechaCierre,
            'FechaCreacion' => $fechaCreacion->format('Y-m-d H:i:s'),
            'FechaModificacion' => $this->FechaModificacion,
           // 'idEstadoInventario' => $this->idEstadoInventario,
            'idEstadoInventario' => $this->estadoInventario->Estado,
            'idUsuario' => $this->idUsuario,
            'idTipoInventario' => $this->idTipoInventario,
            //'almacen' => $this->almacen->descricpion,
            

           
        ];
    }
}
