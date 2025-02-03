<?php

namespace Modules\Enfermeria\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Emergencia\Http\Resources\EstanciaCamaResource;
use Modules\Common\Http\Resources\EvolucionResource;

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
        $evoluciones = $this->Evoluciones->sortByDesc('Fecha');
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
            'Evoluciones' => EvolucionResource::collection($evoluciones),
        ];
    }
}
