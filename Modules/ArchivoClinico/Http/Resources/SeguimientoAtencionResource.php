<?php

namespace Modules\ArchivoClinico\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class SeguimientoAtencionResource extends JsonResource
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

            'IdCuentaAtencion'  => isset($this->IdAtencion) ? $this->IdCuentaAtencion : null,
            'IdPaciente'        => isset($this->IdAtencion) ? $this->IdPaciente : null,
            'Paciente'          => isset($this->IdAtencion) ? ($this->Paciente->NroHistoriaClinica.' '.$this->Paciente->NombreCompleto) : null,
            'Ingreso'           => isset($this->IdAtencion) ? ('Fech. Ing: '. Carbon::parse($this->FechaIngreso)->format('d/m/Y').' - '.$this->tipoServicio->Descripcion.'- (Estado: '.$this->cuenta->estado->Descripcion.')') : null,
            'Financiamiento'    => isset($this->IdAtencion) ? ('IAFA Act. : '.$this->tipoFinanciamiento->Descripcion) : null


        ];
    }
}
