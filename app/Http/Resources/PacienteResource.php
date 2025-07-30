<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class PacienteResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $Edad = $this->Edad;
        return [
            'IdPaciente' => $this->IdPaciente,
            'IdEstadoCivil' => $this->IdEstadoCivil,
            'IdTipoSexo' => $this->IdTipoSexo,
            'IdFactDocIdent' => optional($this->TipoDocIdentidad->DocumentoFact)->id,
            'Sexo' => needle($this->TipoSexo)->Descripcion,
            'Edad' => $Edad->Edad,
            'TipoEdad' => $Edad->TipoEdad,
            'IdTipoEdad' => $Edad->IdTipoEdad,
            'ApellidosNombres' => $this->FullName,
            'ApellidoPaterno' => $this->ApellidoPaterno,
            'ApellidoMaterno' => $this->ApellidoMaterno,
            'PrimerNombre' => $this->PrimerNombre,
            'SegundoNombre' => $this->SegundoNombre,
            'TercerNombre' => $this->TercerNombre,
            'FechaNacimiento' => $this->FechaNacimiento,
            'FechaNacimientoText' => dateFormat($this->FechaNacimiento,'Y-m-d'),
            'NroDocumento' => $this->NroDocumento,
            'tipoDocIdentidad' => needle($this->TipoDocIdentidad)->Descripcion,
            'Telefono' => $this->Telefono,
            'Email' => $this->Email,
            'DireccionDomicilio' => $this->DireccionDomicilio,
            'IdTipoOcupacion' => $this->IdTipoOcupacion,
            'tipoOcupacion' => needle($this->TipoOcupacion)->descripcion,
            'IdTipoNumeracion' => $this->IdTipoNumeracion,
            'NroHistoriaClinica' => $this->NroHistoriaClinica,
            'IdPaisProcedencia' => $this->IdPaisProcedencia,
            'PaisProcedencia' => needle($this->PaisProcedencia)->Nombre,
            'IdPaisNacimiento' => $this->IdPaisNacimiento,
            'PaisNacimiento' => needle($this->PaisNacimiento)->Nombre,
            'GrupoSanguineo' => $this->GrupoSanguineo,
            'FactorRh' => $this->FactorRh,
            'madreDocumento' => $this->madreDocumento,
            'IdCondicionMaterna' => $this->IdCondicionMaterna,
            'IdDocIdentidad' => $this->IdDocIdentidad,

        ];
        return parent::toArray($request);
    }
}
