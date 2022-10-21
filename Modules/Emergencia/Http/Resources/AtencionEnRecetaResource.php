<?php

namespace Modules\Emergencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AtencionEnRecetaResource extends JsonResource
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
            'IdCuenta' => $this->IdCuentaAtencion,
            'IdServicioActual' => $this->IdServicioEgreso,
            'ServicioActual' => $this->servicioEgreso->Nombre,

            'IdMedicoActual' => $this->ultimaEstancia->IdMedicoOrdena,
            'MedicoActual' => needle($this->ultimaEstancia->medicoOrdena)->empleado->ApellidosNombres,
            'LlegoAlServicio' => $this->ultimaEstancia->LlegoAlServicio,

            'Paciente' => $this->paciente->ApellidosNombres,
            'NroHistoriaClinica' => $this->paciente->NroHistoriaClinica,
            'FechaNacimiento' => $this->paciente->FechaNacimiento,

            'RecetaGrupos' => $this->recetaGrupos()->map(function($grupo) {
                return [
                    'IdCuenta' => $grupo->idCuentaAtencion,
                    // 'Fecha' => $grupo->FechaReceta,
                    'Fecha' => $grupo->FechaReceta->format('d-m-Y H:i'),
                    'IdMedico' => $grupo->idMedicoReceta,
                    'IdServicio' => $grupo->idServicioReceta,
                    'NombreServicio' => needle($grupo->servicio)->Nombre,
                    'NombreMedico' => needle(needle($grupo->medico)->empleado)->ApellidosNombres,
                ];
            }),
        ];
    }
}
