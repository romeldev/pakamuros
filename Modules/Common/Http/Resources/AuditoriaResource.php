<?php

namespace Modules\Common\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AuditoriaResource extends JsonResource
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
            'IdAuditoria' => $this->IdAuditoria,
            'Fecha' => $this->FechaHora,
            'Tabla' => trim($this->Tabla),
            'IdRegistro' => $this->IdRegistro,
            'Accion' => $this->AccionText,
            'IdEmpleado' => $this->IdEmpleado,
            'IdListItem' => $this->idListItem,
            'NombrePc' => trim($this->nombrePc),
            'Observaciones' => trim($this->observaciones),
            'Payload' => $this->Payload,

            'Empleado' => $this->Empleado->ApellidosNombres,
        ];
    }
}
