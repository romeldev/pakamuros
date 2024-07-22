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
            'Asegurado' => $this->Asegurado,
            'IdTipoSeguro' => $this->IdTipoSeguro,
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
            'IdPais' => $this->Paciente->IdPaisDomicilio,
            'IdDepartamento' => optional(optional($this->Paciente->DistritoProcedencia)->Provincia)->IdDepartamento,
            'IdProvincia' => (int)$this->Paciente->DistritoProcedencia->IdProvincia,
            'IdDistrito' => $this->Paciente->IdDistritoDomicilio,
            'FechaNacimiento' => $this->Paciente->FechaNacimiento,
            'IdDocIdentidad' => $this->Paciente->IdDocIdentidad,
            'NroDocumento' => $this->Paciente->NroDocumento,
            'Direccion' => $this->Paciente->DireccionDomicilio,
            'Telefono' => $this->Paciente->Telefono,
            //not found
            'UbigeoRes' => $this->UbigeoRes,
        ];
    }
}
