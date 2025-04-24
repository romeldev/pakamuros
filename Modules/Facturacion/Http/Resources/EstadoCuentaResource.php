<?php

namespace Modules\Facturacion\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class EstadoCuentaResource extends JsonResource
{

    public function toArray($request)
    {   
        return [
            'IdAtencion'        => $this->IdAtencion,
            'IdCuentaAtencion'  => $this->IdCuentaAtencion,
            'Edad'              => $this->Edad,
            'FechaIngreso'      => $this->FechaIngreso ? Carbon::parse($this->FechaIngreso)->format('d/m/Y').' '.$this->HoraIngreso : '',
            'HoraIngreso'       => $this->HoraIngreso,
            'FechaEgreso'       => $this->FechaEgreso ? Carbon::parse($this->FechaEgreso)->format('d/m/Y').' '.$this->HoraEgreso : '',
            'HoraEgreso'        => $this->HoraEgreso,

            //paciente
            'ApellidoPaterno'   => $this->Paciente->ApellidoPaterno,
            'ApellidoMaterno'   => $this->Paciente->ApellidoMaterno,
            'PrimerNombre'      => $this->Paciente->PrimerNombre,
            'SegundoNombre'     => $this->Paciente->SegundoNombre,
            'ApeNombres'        => $this->Paciente->ApellidosNombres,
            'NroDocumento'      => $this->Paciente->NroDocumento,
            'NroArchivo'        => $this->Paciente->NroHistoriaClinica,
            'FechaNacimiento'   => $this->Paciente->FechaNacimiento ? Carbon::parse($this->Paciente->FechaNacimiento)->format('d/m/Y') : '',

            'EstadoCuenta'  => $this->Cuenta->Estado,
            'EstadoAtencion'=> $this->Estado,

            //tipo financiamiento == producto plan
            'TipoFinanciamiento'    => $this->TipoFinanciamiento->Descripcion,

            'FuenteFinanciamiento'  => $this->FuenteFinanciamiento->Descripcion,

            'ServicioIngreso'   => $this->ServicioIngreso->Nombre,

        ];
    }
}
