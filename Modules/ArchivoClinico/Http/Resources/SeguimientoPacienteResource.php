<?php

namespace Modules\ArchivoClinico\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SeguimientoPacienteResource extends JsonResource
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

            'ApellidosNombre'   => capitalize($this->NombreCompleto),
            'ApellidoPaterno'   => capitalize($this->ApellidoPaterno),
            'ApellidoMaterno'   => capitalize($this->ApellidoMaterno),
            'PrimerNombre'      => $this->PrimerNombre,
            'SegundoNombre'     => $this->SegundoNombre,
            'Nombres'           => capitalize($this->PrimerNombre.' '.$this->SegundoNombre),
            'FechaNacimiento'   => $this->FechaNacimiento->format('d/m/Y'),
            'NroDocumento'      => $this->NroDocumento,
            'Domicilio'         => $this->DireccionDomicilio,
            'Sexo'              => $this->Sexo->Descripcion,
            'Telefono'          => $this->Telefono,
            'FactorRh'          => $this->FactorRh,
            'GrupoSanguineo'    => $this->GrupoSanguineo,
            'Alergias'          => $this->Alergias,
            'Padres'            => 'Pad: '.$this->NombrePadre.' Mad: '.$this->NombreMadre,
            'TipoNumeracion'    => $this->TipoNumeracion->Descripcion,
            'IdDocIdentidad'    => $this->IdDocIdentidad,
            'NroArchivo'        => $this->NroHistoriaClinica,
            'Edad'              => $this->EdadText,

        ];
    }
}
