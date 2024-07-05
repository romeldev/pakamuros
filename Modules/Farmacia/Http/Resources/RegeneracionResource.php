<?php

namespace Modules\Farmacia\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class RegeneracionResource extends JsonResource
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
            'IdAlmacen' => $this->IdAlmacen,
            'IdEmpleado' => $this->IdEmpleado,
            'Almacen' => $this->Almacen->descripcion,
            'Usuario' => $this->Empleado->ApellidosNombres,
            'FechaInicio' => $this->created_at->format('Y-m-d H:i:s'),
            'FechaFin' => $this->updated_at->format('Y-m-d H:i:s'),
            'Detalles' => RegeneracionDetResource::collection($this->Detalles)
        ];
    }
}
