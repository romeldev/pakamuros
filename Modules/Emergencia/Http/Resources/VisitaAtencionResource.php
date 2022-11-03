<?php

namespace Modules\Emergencia\Http\Resources;

use App\SIGH\SIGHModels\Enfermeria\catalogoVariable;
use Illuminate\Http\Resources\Json\JsonResource;

class VisitaAtencionResource extends JsonResource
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
            'IdAtencion' => $this->IdAtencion,
            'IdCuenta' => $this->IdCuenta,
            'IdPaciente' => $this->IdPaciente,
            'Paciente' => $this->paciente->ApellidosNombres,
            'NroHistoria' => $this->paciente->NroHistoriaClinica,
            'NroDocumento' => $this->paciente->NroDocumento,
            'IdServicioActual' => $this->ultimaEstancia->servicio->Nombre,
            'ServicioActual' => $this->ultimaEstancia->IdServicio,
            'LlegoAlServicio' => $this->ultimaEstancia->LlegoAlServicio,
            'IdCama' => $this->ultimaEstancia->IdCama,
            'Cama' => $this->ultimaEstancia->cama->Codigo,
        ];
    }
}
