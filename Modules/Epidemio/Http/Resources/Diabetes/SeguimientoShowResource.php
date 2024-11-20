<?php

namespace Modules\Epidemio\Http\Resources\Diabetes;
use Illuminate\Http\Resources\Json\JsonResource;

class SeguimientoShowResource extends JsonResource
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
            'IdSeguimiento' => $this->IdSeguimiento,
            'IdPaciente' => $this->IdPaciente,
            'IdCuentaAtencion' => $this->IdCuentaAtencion,
            'EsControl' => $this->EsControl,
            'Edad' => $this->Edad,
            'IdGradoInstruccion' => $this->IdGradoInstruccion,
            'GradoInstruccion' => $this->GradoInstruccion->Descripcion,
            'Asegurado' => $this->Asegurado,
            'IdTipoSeguro' => $this->IdTipoSeguro,
            'TipoSeguro' => $this->TipoSeguro->Descripcion,
            'OtroSeguro' => $this->OtroSeguro,
            'NroFicha' => $this->NroFicha,
            'EESS' => $this->EESS,
            'TelefonoAcompanante' => $this->TelefonoAcompanante,
            //PACIENTE
            'NroHistoriaClinica' => $this->Paciente->NroHistoriaClinica,
            'ApellidosNombres' => $this->Paciente->ApellidosNombres,
            'ApellidoPaterno' => $this->Paciente->ApellidoPaterno,
            'ApellidoMaterno' => $this->Paciente->ApellidoMaterno,
            'Nombres' => $this->Paciente->Nombres,
            'IdSexo' => $this->Paciente->IdTipoSexo,
            'Sexo' => $this->Paciente->Sexo->Descripcion,
            'IdPais' => $this->Paciente->IdPaisDomicilio,
            'Pais' => $this->Paciente->PaisDomicilio->Nombre,
            'IdDistrito' => $this->IdDistrito,
            'Distrito' => $this->Distrito->Nombre,
            'IdProvincia' => (int)$this->Distrito->IdProvincia,
            'Provincia' => $this->Distrito->Provincia->Nombre,
            'IdDepartamento' => (int)$this->Distrito->Provincia->IdDepartamento,
            'Departamento' => $this->Distrito->Provincia->Departamento->Nombre,
            'FechaNacimiento' => $this->Paciente->FechaNacimiento,
            'IdDocIdentidad' => $this->Paciente->IdDocIdentidad,
            'DocIdentidad' => $this->Paciente->DocIdentidad->Descripcion,
            'NroDocumento' => $this->Paciente->NroDocumento,
            'Direccion' => $this->Paciente->DireccionDomicilio,
            'Telefono' => $this->Paciente->Telefono,
            //not found
            'UbigeoRes' => $this->UbigeoRes,
        ];
    }
}
