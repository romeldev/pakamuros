<?php

namespace Modules\Emergencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TransferenciaResource extends JsonResource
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
            'IdEstanciaHospitalaria' => $this->IdEstanciaHospitalaria,
            'FechaHoraOcupacion' => $this->fechaHoraOcupacion,
            'CodigoCama' => $this->fechaHoraOcupacion,
            'IdCama' => $this->cama? $this->cama->IdCama: null,
            'CodigoCama' => $this->cama? $this->cama->Codigo: null,
            'IdServicio' => $this->servicio->IdServicio,
            'EsObservacionEmergencia' => $this->servicio->EsObservacionEmergencia,

            'CodigoServicio' => $this->servicio->Codigo,
            'NombreServicio' => $this->servicio->Nombre,

            'IdMedicoOrdena' => needle($this->medicoOrdenaOrigen)->IdMedico,
            'NombreMedicoOrdena' => needle(needle($this->medicoOrdenaOrigen)->empleado)->ApellidosNombres,

            'IdMedicoRecibe' => needle($this->medicoOrdena)->IdMedico,
            'NombreMedicoRecibe' => needle(needle($this->medicoOrdena)->empleado)->ApellidosNombres,

            'IdDiagnostico' => needle($this->diagnostico)->IdDiagnostico,
            'DescripcionDiagnostico' => needle($this->diagnostico)->Descripcion,

            'Secuencia' => $this->Secuencia,
            'LlegoAlServicio' => $this->LlegoAlServicio,

        ];
    }
}
