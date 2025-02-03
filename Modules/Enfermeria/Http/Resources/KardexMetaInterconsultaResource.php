<?php

namespace Modules\Enfermeria\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Common\Http\Resources\InterconsultaShowResource;

class KardexMetaInterconsultaResource extends JsonResource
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
            'IdEvolucion' => $this->IdEvolucion,
            'Fecha' => $this->Fecha->format('d-m-Y H:i:s'),
            'IdCuenta' => $this->Atencion->IdCuentaAtencion,
            'Servicio' => $this->Servicio->Nombre,
            'Medico' => $this->Medico->Empleado->ApellidosNombres,
            'Interconsultas' => InterconsultaShowResource::collection($this->Interconsultas),
        ];
    }
}
