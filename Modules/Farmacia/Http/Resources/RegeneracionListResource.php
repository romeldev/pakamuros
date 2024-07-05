<?php

namespace Modules\Farmacia\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class RegeneracionListResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        if ($this->detalles_count > 0) {
            $porcentaje = ($this->procesados_count / $this->detalles_count) * 100;
        } else {
            $porcentaje = 0;
        }
        return [
            'id' => $this->id,
            'IdAlmacen' => $this->IdAlmacen,
            'IdEmpleado' => $this->IdEmpleado,
            'Porcentaje' => $porcentaje,
            'PuedeRegenerar' => $porcentaje != 100,
            'Almacen' => $this->Almacen->descripcion,
            'Usuario' => $this->Empleado->ApellidosNombres,
            'FechaInicio' => $this->created_at->format('Y-m-d H:i:s'),
            'FechaFin' => $this->updated_at->format('Y-m-d H:i:s'),
        ];
    }
}
