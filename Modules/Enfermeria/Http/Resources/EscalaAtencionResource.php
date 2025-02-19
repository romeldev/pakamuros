<?php

namespace Modules\Enfermeria\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class EscalaAtencionResource extends JsonResource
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

            'IdEscalaAtencion' => $this->IdEscalaAtencion,
            'IdEscala' => $this->IdEscala,
            'nombreEscala' => $this->escala->Descripcion ?? null,
            'IdAtencion' => $this->IdAtencion ?? 378282,

            'IdUsuario' => $this->IdUsuario,
            'servicioIngreso' => $this->atencion->estanciaActual->servicio->Nombre,
            'FechaRegistro' => $this->FechaRegistro ? $this->FechaRegistro->format('Y-m-d H:i') : null,
            'nombreUsuario' => $this->usuario->Nombres . ' ' . $this->usuario->ApellidoPaterno. ' ' . $this->usuario->ApellidoMaterno,  // Nombres' en el modelo Empleado

            'escalaDetalles' => EscalaAtencionDetalleResource::collection($this->escalaDetalles),
        ];

    }

}
