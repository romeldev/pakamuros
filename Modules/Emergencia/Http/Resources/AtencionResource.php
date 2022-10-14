<?php

namespace Modules\Emergencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AtencionResource extends JsonResource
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
            'IdCuentaAtencion' => $this->IdCuentaAtencion,
            'IdTipoServicio' => $this->IdTipoServicio,
            'Paciente' => $this->paciente->ApellidosNombres,
            'NroHistoriaClinica' => $this->paciente->NroHistoriaClinica,
            'FechaNacimiento' => $this->paciente->FechaNacimiento,
            'FechaIngreso' => $this->FechaIngreso,
            'FechaEgreso' => $this->FechaEgreso,
            
            'IdServicioActual' => $this->IdServicioEgreso,
            'IdEspecialidadActual' => $this->servicioEgreso->IdEspecialidad,
            'ServicioActual' => $this->servicioEgreso->Nombre,

            'TipoNumeracion' => $this->paciente->tipoNumeracionHistoria->Descripcion,
            'Plan' => $this->fuenteFinanciamiento->Descripcion,
            'LlegoAlServicio' => $this->calLLegoAlServicio($this->estancias),
            'NroEstancias' => count($this->estancias),
        ];
    }

    public function calLLegoAlServicio($estancias)
    {
        $ultimaEstancia = $estancias->sortByDesc('Secuencia')->first();
        return $ultimaEstancia->LlegoAlServicio;
    }
}
