<?php

namespace Modules\Enfermeria\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class KardexResource extends JsonResource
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
            'IdKardex' => $this->IdKardex,
            'IdAtencion' => $this->IdAtencion,
            'IdEmpleado' => $this->IdEmpleado,
            'IdServicio' => $this->IdServicio,
            'Secuencia' => $this->Secuencia,
            'FechaApertura' => $this->FechaApertura,

            'IdServicio' => $this->Estancia->IdServicio,
            'Servicio' => $this->Estancia->Servicio->Nombre,
            'Empleado' => $this->Empleado->ApellidosNombres,
            'Cama' => $this->Estancia->Cama->Codigo,
            'Piso'  => $this->Piso
        ];
    }
}
