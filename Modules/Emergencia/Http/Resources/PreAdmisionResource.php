<?php

namespace Modules\Emergencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PreAdmisionResource extends JsonResource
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
            'IdTriaje' => $this->IdTriaje,
            'IdServicioTriaje' => $this->IdServicioTriaje,
            'IdOrigenAtencion' => $this->IdOrigenAtencion,

            // OF CONTROL
            'IdTipoServicio' => $this->IdTipoServicio,

            //PACIENTE
            'IdSiaSis' => $this->IdSiaSis,
            'IdDocIdentidad' => $this->IdDocIdentidad,
            'NroDocumento' => $this->NroDocumento,
            'ApellidoPaterno' => $this->ApellidoPaterno,
            'ApellidoMaterno' => $this->ApellidoMaterno,
            'Nombres' => $this->Nombres,
            'IdTipoEdad' => $this->IdTipoEdad,
            'IdTipoSexo' => $this->IdTipoSexo,
            'Edad' => $this->Edad,
            'FechaNacimiento' => $this->FechaNacimiento,
            'Telefono' => $this->Telefono,
            'Acompaniante' => $this->Acompaniante,
            'AcompanianteParentesco' => $this->AcompanianteParentesco,
            'created_at' => $this->created_at,

            // CALCULADOS
            'EdadText' => $this->EdadText,
            'ApellidosNombres' => $this->ApellidosNombres,

            // RELACIONES
            'ServicioTriaje' => $this->servicioTriaje->Nombre,
            'OrigenAtencion' => $this->origenAtencion->Descripcion,
            'DocIdentidad' => $this->docIdentidad->Descripcion,
            'TipoEdad' => $this->tipoEdad->Descripcion,
            'TipoSexo' => $this->tipoSexo->Descripcion,
            'DocIdentidad' => $this->docIdentidad->Descripcion,

            'IdAtencion' => $this->IdAtencion,
        ];
    }
}
