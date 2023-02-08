<?php

namespace Modules\Emergencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class EvolucionDietaResource extends JsonResource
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
            'IdEvolucionDieta' => $this->IdEvolucionDieta,
            'IdEvolucion' => $this->IdEvolucion,
            'IdDietaTipoRacion' => $this->IdDietaTipoRacion,
            'IdDietaConsistencia' => $this->IdDietaConsistencia,
            'IdDietaTipo1' => $this->IdDietaTipo1,
            'IdDietaTipo2' => $this->IdDietaTipo2,
            'VolToma' => $this->VolToma,
            'ProtToma' => $this->ProtToma,
            'ObservacionDieta' => $this->ObservacionDieta,
            'ObservacionMenu' => $this->ObservacionMenu,
            'Fecha' => $this->Fecha,

            // RELACIONES
            'MedicoEvolucion' => $this->evolucion->medico->empleado->ApellidosNombres,
            'FechaEvolucion' => $this->evolucion->Fecha,
            'DietaTipoRacion' => $this->tipoRacion->Descripcion,
            'DietaConsistencia' => $this->consistencia->Descripcion,
            'DietaTipo1' => $this->dietaTipo1->Descripcion,
            'DietaTipo2' => $this->dietaTipo2->Descripcion,
            'DietaDescripcion' => $this->DietaDescripcion,
        ];
    }
}
