<?php

namespace Modules\Enfermeria\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TransferenciasPendientesResource extends JsonResource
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
            'IdEstancia' => $this->IdEstanciaHospitalaria,
            'IdAtencion' => $this->IdAtencion,
            'IdDiagnostico' => $this->IdDiagnostico,
            'IdMedicoEnvia' => $this->IdMedicoEnvia,
            'IdMedicoRecibe' => $this->IdMedicoRecibe,
            'FechaHoraOcupacion' => $this->FechaHoraOcupacion,
            'IdServicio' => $this->IdServicio,

            // Relaciones
            'Servicio' => $this->Servicio->Nombre,
            'MedicoEnvia' => $this->MedicoEnvia->Empleado->ApellidosNombres,
            'MedicoRecibe' => $this->MedicoRecibe->Empleado->ApellidosNombres,
            'IdCuenta' => $this->Atencion->IdCuenta,
            'Paciente' => $this->Atencion->Paciente->ApellidosNombres,
            'NroHistoria' => $this->Atencion->Paciente->NroHistoriaClinica,
            'NroDocumento' => $this->Atencion->Paciente->NroDocumento,

            'Diagnostico' => $this->Diagnostico->Descripcion,
            'CodigoDiagnostico' => $this->Diagnostico->Codigo,
        ];
    }
}
