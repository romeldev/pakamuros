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
            'NroHistoria' => $this->paciente->NroHistoriaClinica,
            'NroDocumento' => $this->paciente->NroDocumento,
            'IdServicioActual' => $this->ultimaEstancia->IdServicio,
            'ServicioActual' => $this->ultimaEstancia->servicio->Nombre,
            'LlegoAlServicio' => $this->ultimaEstancia->LlegoAlServicio,
            // 'IdCamaActual' => $this->ultimaEstancia->IdCama,
            // 'CamaActual' => $this->ultimaEstancia->cama->Codigo,
            'IdCamaActual' => 123,
            'CamaActual' => "cama demo",

            'IdMedicoActual' => $this->ultimaEstancia->IdMedicoOrdena,
            'IdEmpleadoActual' => $this->ultimaEstancia->medicoOrdena->IdEmpleado,
            'MedicoActual' => $this->ultimaEstancia->medicoOrdena->Empleado->ApellidosNombres,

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
