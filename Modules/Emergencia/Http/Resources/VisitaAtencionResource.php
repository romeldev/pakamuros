<?php

namespace Modules\Emergencia\Http\Resources;

use App\SIGH\Models\Enfermeria\catalogoVariable;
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
            'NroHistoria' => $this->paciente->NroHistoriaClinica,
            'NroDocumento' => $this->paciente->NroDocumento,

            'IdServicioActual' => $this->estanciaActual->IdServicio,
            'ServicioActual' => $this->estanciaActual->servicio->Nombre,
            'LlegoAlServicio' => $this->estanciaActual->LlegoAlServicio,
            'IdCamaActual' => $this->ultimaEstancia->IdCama,
            'CamaActual' => $this->ultimaEstancia->cama->Codigo,
            'IdMedicoActual' => $this->estanciaActual->IdMedicoRecibe,
            'IdEmpleadoActual' => $this->estanciaActual->medicoRecibe->IdEmpleado,
            'MedicoActual' => $this->estanciaActual->medicoRecibe->empleado->ApellidosNombres,

            'Paciente' => $this->paciente->only([
                'ApellidosNombres',
                'NroHistoriaClinica',
                'NroDocumento',
                'EdadText',
                'datosAdicionales',
            ]),
        ];
    }
}
