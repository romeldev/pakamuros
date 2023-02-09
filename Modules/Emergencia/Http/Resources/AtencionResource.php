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
        $ultimaEstancia = $this->estancias->sortByDesc('Secuencia')->first();

        return [
            'IdAtencion' => $this->IdAtencion,
            'IdCuentaAtencion' => $this->IdCuentaAtencion,
            'IdTipoServicio' => $this->IdTipoServicio,
            'IdPaciente' => $this->IdPaciente,
            'Paciente' => $this->Paciente->ApellidosNombres,
            'NroHistoriaClinica' => $this->Paciente->NroHistoriaClinica,
            'FechaNacimiento' => $this->Paciente->FechaNacimiento,
            'FechaIngreso' => $this->FechaIngreso,
            'FechaEgreso' => $this->FechaEgreso,

            'IdServicioActual' => $this->IdServicioEgreso,
            'IdEspecialidadActual' => $this->ServicioEgreso->IdEspecialidad,

            // 'IdServicioActual' => $this->ultimoServicio->IdServicio,
            // 'IdEspecialidadActual' => $this->ultimoServicio->servicio->IdEspecialidad,

            'ServicioActual' => $this->ServicioEgreso->Nombre,

            'TipoNumeracion' => $this->Paciente->TipoNumeracion->Descripcion,
            'Plan' => $this->fuenteFinanciamiento->Descripcion,
            'NroEstancias' => count($this->estancias),
            'LlegoAlServicio' => $ultimaEstancia->LlegoAlServicio,
            'IdUltimaEstancia' => $ultimaEstancia->IdEstanciaHospitalaria,

            // CALCULADOS
            'FechaHoraIngreso' => $this->FechaHoraIngreso,

            // RELACIONES
            'IdEstadoCuenta' => $this->Cuenta->IdEstado,
            'Estancias' => $this->Estancias->map(function($estancia) {
                return [
                    'IdEstancia' => $estancia->IdEstanciaHospitalaria,
                    'Servicio' => $estancia->Servicio->Nombre,
                ];
            }),

            'IdUsuarioCrea' => $this->Cuenta->IdUsuarioCrea,
            'IdUsuarioModifica' => $this->Cuenta->IdUsuarioModifica,

            'UsuarioCrea' => $this->Cuenta->UsuarioCrea->ApellidosNombres,
            // 'UsuarioModifica' => $this->Cuenta->UsuarioModifica->Usuario,
        ];
    }
}
