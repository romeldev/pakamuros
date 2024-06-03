<?php

namespace Modules\Enfermeria\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class NotaEnfermeriaResource extends JsonResource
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
            'IdNota' => $this->IdNota,
            'IdAtencion' => $this->IdAtencion,
            'IdServicio' => $this->IdServicio,
            'SecEstancia' => $this->SecEstancia,
            'IdResponsable' => $this->Responsable->ApellidosNombres,
            'FechaApertura' => $this->FechaApertura,
            'FechaCierre' => $this->FechaCierre,
            'FechaCierre' => $this->FechaCierre,
            'DatosSubjetivos' => $this->DatosSubjetivos,
            'DatosObjetivos' => $this->DatosObjetivos,
            'Observacion' => $this->Observacion,
            'IdSignoVital' => $this->IdSignoVital,
           // 'Estado' => $this->Estado,
           'Estado' => $this->Estado == 0 ? 'Abierto' : 'Cerrado',
       //    'Usuario' => $this->Usuario->ApellidosNombres,
          //  'Servicio' => $this->EstanciaActual->Servicio->Nombre,

            // // Relations
            // 'Usuario' => $this->Usuario->ApellidosNombres,
            // 'IdEvolucion' => $this->Evolucion? $this->Evolucion->IdEvolucion: null,
        ];
    }
}
