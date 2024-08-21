<?php

namespace Modules\Common\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ReportarPacienteResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        //$Edad = $this->Edad;
        return [
            'IdPaciente' => $this->IdPaciente,
            'IdEstadoCivil' => $this->IdEstadoCivil,
            'IdTipoSexo' => $this->IdTipoSexo,
            'Sexo' => $this->Sexo->Descripcion,
            'Edad' => $this->Edad,
            'TipoEdad' => $this->TipoEdad,
            'ApellidosNombres' => $this->ApellidosNombres,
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
            'DireccionDomicilio' => $this->DireccionDomicilio,
            'NroHistoriaClinica' => $this->NroHistoriaClinica,
            'Reportado' => $this->Reportado,



        ];
    }
}
