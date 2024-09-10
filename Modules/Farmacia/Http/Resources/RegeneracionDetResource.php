<?php

namespace Modules\Farmacia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class RegeneracionDetResource extends JsonResource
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
           'id' => $this->id,
           'IdEmpleado' => $this->IdEmpleado,
           'IdProducto' => $this->IdProducto,
           'Procesando' => $this->Procesando,
           'Saldo' => $this->Saldo,
           'Estado' => $this->Procesando ? 'Procesando' : 'Completado',
           'EstadoColor' => $this->Procesando ? 'error' : 'success',
           'Producto' => optional($this->Producto)->Nombre,
           'Codigo' => optional($this->Producto)->Codigo,
           'Usuario' => $this->Empleado->ApellidosNombres,
           'FechaInicio' => $this->created_at->format('Y-m-d H:i:s'),
           'FechaFin' => $this->updated_at->format('Y-m-d H:i:s'),
        ];
    }
}
