<?php

namespace Modules\Facturacion\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class EstadoCuentaResource extends JsonResource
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
            'IdAtencion'        => $this->IdAtencion,
            'IdCuentaAtencion'  => $this->IdCuentaAtencion,
            'Edad'              => $this->Edad,
            'FechaIngreso'      => $this->FechaIngreso ? Carbon::parse($this->FechaIngreso)->format('d/m/Y').' '.$this->HoraIngreso : '',
            'HoraIngreso'       => $this->HoraIngreso,
            'FechaEgreso'       => $this->FechaEgreso ? Carbon::parse($this->FechaEgreso)->format('d/m/Y').' '.$this->HoraEgreso : '',
            'HoraEgreso'        => $this->HoraEgreso,

            //paciente
            'ApellidoPaterno'   => $this->paciente->ApellidoPaterno,
            'ApellidoMaterno'   => $this->paciente->ApellidoMaterno,
            'PrimerNombre'      => $this->paciente->PrimerNombre,
            'SegundoNombre'     => $this->paciente->SegundoNombre,
            'ApeNombres'        => $this->Paciente->ApellidosNombres,
            'NroDocumento'      => $this->paciente->NroDocumento,
            'NroArchivo'        => $this->paciente->NroHistoriaClinica,
            'FechaNacimiento'   => $this->paciente->FechaNacimiento ? Carbon::parse($this->paciente->FechaNacimiento)->format('d/m/Y') : '',

            //cuenta
            'CuentaEstado'  => $this->cuenta->estado->Descripcion,

            //tipo financiamiento == producto plan
            'TipoFinanciamiento'    => $this->tipoFinanciamiento->Descripcion,

            //fuente financiamiento
            'FuenteFinanciamiento'  => $this->fuenteFinanciamiento->Descripcion,

            // servicio ingreso
            'ServicioIngreso'   => $this->servicioIngreso->Nombre,

        ];
    }
}
