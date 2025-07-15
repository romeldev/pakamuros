<?php

namespace Modules\Emergencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class EstanciaResource extends JsonResource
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
            'IdEstancia' => $this->IdEstancia,
            'Secuencia' => $this->Secuencia,
            'FechaRegistro' => $this->FechaRegistro,
            'FechaHoraOcupacion' => $this->FechaHoraOcupacion,
            'FechaHoraDesocupacion' => $this->FechaHoraDesocupacion,
            'IdServicio' => $this->IdServicio,
            'IdCama' => $this->IdCama,
            'IdAtencion' => $this->IdAtencion,
            'Recibido' => $this->Recibido,
            'IdDiagnostico' => $this->IdDiagnostico,

            'IdMedicoEnvia' => $this->IdMedicoEnvia,
            'IdMedicoRecibe' => $this->IdMedicoRecibe,

            'MedicoRecibe' => $this->MedicoRecibe->Empleado->ApellidosNombres,
            'MedicoEnvia' => $this->MedicoEnvia->Empleado->ApellidosNombres,

            // RELACIONES
            'Servicio' => $this->Servicio->Nombre,
            'Diagnostico' => optional($this->Diagnostico)->Descripcion,
            'CodigoDiagnostico' => optional($this->Diagnostico)->CodigoCIE10,
            'IdTipoServicio' => $this->Servicio->IdTipoServicio,
            'Cama' => new EstanciaCamaResource($this->Cama),
            'TieneSignos' => $this->SignosVitales ? $this->SignosVitales->count()  : 0,
            'TieneSignosObs' => $this->SignosVitalesObs ? $this->SignosVitalesObs->count()  : 0,
            'Especialidad' => $this->Servicio->Especialidad->Nombre,
        ];
    }
}
