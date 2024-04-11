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
       $fechaModidicacion = Carbon::parse($this->FechaModificacion);
       $fechaCierre = Carbon::parse($this->FechaCierre);


        return [
            'idInventario' => $this->idInventario,
            //'IdTipoServicio' => $this->IdTipoServicio,
            'idAlmacen' => $this->idAlmacen,
           // 'idAlmacen' => $this->almacen->idAlmacen,
            'nombreAlmacen' => $this->almacen->descripcion,
            'numeroInventario' => $this->numeroInventario,
            'FechaCierre' => $fechaCierre->format('Y-m-d'),
            'FechaCreacion' => $fechaCreacion->format('Y-m-d'),
           // 'FechaCreacion' => $fechaCreacion->format('Y-m-d H:i'),
            'FechaModificacion' =>  $fechaModidicacion->format('Y-m-d'),
           // 'idEstadoInventario' => $this->idEstadoInventario,
            'idEstadoInventario' => $this->idEstadoInventario,
             'estadoI' => $this->estadoInventario->Estado,
          //  'idEstadoInventario' => $this->idEstadoInventario,
            'idUsuario' => $this->idUsuario,
            'idTipoInventario' => $this->idTipoInventario,
            //'almacen' => $this->almacen->descricpion,
            
        ];
    }
}
