<?php

namespace Modules\Enfermeria\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class EscalaCaidaResource extends JsonResource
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
            'IdEscalaCaida' => $this->IdEscalaCaida,
            'IdAtencion' => $this->IdAtencion ?? 378282,
            'IdEscala' => $this->IdEscala,
            'nombreEscala' => $this->escalaList->Descripcion ?? null,
            'IdUsuario' => $this->IdEscala,
            'servicioIngreso' => $this->atencion->estanciaActual->servicio->Nombre,
            'FechaRegistro' => $this->FechaRegistro ? $this->FechaRegistro->format('Y-m-d H:i') : null,
            'nombreUsuario' => $this->usuario->Nombres . ' ' . $this->usuario->ApellidoPaterno. ' ' . $this->usuario->ApellidoMaterno,  // Nombres' en el modelo Empleado

            'DetallesCaidas' => EscalaCaidaDetalleResource::collection($this->escalaCaidaDetalle),

        ];

    }

}
