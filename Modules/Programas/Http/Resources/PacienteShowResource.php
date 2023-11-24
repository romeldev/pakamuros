<?php

namespace Modules\Programas\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PacienteShowResource extends JsonResource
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
            'IdPaciente' => $this->IdPaciente,
            'ApellidoPaterno' => $this->ApellidoPaterno,
            'ApellidoMaterno' => $this->ApellidoMaterno,
            'PrimerNombre' => $this->PrimerNombre,
            'SegundoNombre' => $this->SegundoNombre,
            'TercerNombre' => $this->TercerNombre,
            'FechaNacimiento' => $this->FechaNacimiento,
            'NroDocumento' => $this->NroDocumento,
            'Telefono' => $this->Telefono,
            'DireccionDomicilio' => $this->DireccionDomicilio,
            'IdTipoSexo' => $this->IdTipoSexo,

            'NombrePadre' => $this->NombrePadre,
            'NombreMadre' => $this->NombreMadre,
            'NroHistoria' => $this->NroHistoria,
            'Observacion' => $this->Observacion,
            'GrupoSanguineo' => $this->GrupoSanguineo,
            'FactorRh' => $this->FactorRh,
            'UsoWebReniec' => $this->UsoWebReniec,
            'IdIdioma' => $this->IdIdioma,
            'Email' => $this->Email,

            // RELACIONES
            'CentroPobladoDomicilio' => $this->CentroPobladoDomicilio->Nombre,
            'TipoSexo' => $this->Sexo->Descripcion,
            'Procedencia' => $this->Procedencia->Descripcion,
            'GradoInstruccion' => $this->GradoInstruccion->Descripcion,
            'EstadoCivil' => $this->EstadoCivil->Descripcion,
            'DocIdentidad' => $this->DocIdentidad->Descripcion,
            'Ocupacion' => $this->Ocupacion->descripcion,
            'Numeracion' => $this->TipoNumeracion->Descripcion,
            'PaisDomicilio' => $this->PaisDomicilio->Nombre,
            'DistritoDomicilio' => $this->DistritoDomicilio->Nombre,
            'Etnia' => $this->Etnia->Descripcion,
            'Idioma' => $this->Idioma->Descripcion,
            'Sexo' => $this->Sexo->Descripcion,

            // CALCULADO
            'ApellidosNombres' => $this->ApellidosNombres,
            'IdTipoEdad' => $this->IdTipoEdad,
            'Edad' => $this->Edad,
            'EdadText' => $this->EdadText,

            'TieneAlergias' => $this->TieneAlergias,
            'Alergias' => $this->Alergias,
            'EsGestante' => $this->EsGestante?? false,
        ];
    }
}
