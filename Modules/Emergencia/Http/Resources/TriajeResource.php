<?php

namespace Modules\Emergencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TriajeResource extends JsonResource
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
            // DATOS ATENCION
            'IdTriaje' => $this->IdTriaje,
            'IdServicioTriaje' => $this->IdServicioTriaje,
            'TipoAtencion' => $this->TipoAtencion,
            'TipoAtencionText' => $this->TipoAtencionText,
            'IdServicio' => $this->IdServicio,
            'IdEmpleado' => $this->IdEmpleado,
            'IdAtencion' => $this->IdAtencion,
            'created_at' => $this->created_at,

            // PACIENTE
            'NroDocumento' => $this->NroDocumento,
            'ApellidosNombres' => $this->ApellidosNombres,
            // 'ApellidoPaterno' => $this->ApellidoPaterno,
            // 'ApellidoMaterno' => $this->ApellidoMaterno,
            // 'Nombres' => $this->Nombres,

            // RELACIONES
            'Empleado' => $this->empleado->ApellidosNombres,
            'Servicio' => $this->servicio->Nombre,
            'ServicioTriaje' => $this->servicioTriaje->Nombre,

            
        ];
    }
}
