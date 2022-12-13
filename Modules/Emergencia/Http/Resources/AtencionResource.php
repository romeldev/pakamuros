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
            'Paciente' => $this->paciente->ApellidosNombres,
            'NroHistoriaClinica' => $this->paciente->NroHistoriaClinica,
            'FechaNacimiento' => $this->paciente->FechaNacimiento,
            'FechaIngreso' => $this->FechaIngreso,
            'FechaEgreso' => $this->FechaEgreso,

            'IdServicioActual' => $this->IdServicioEgreso,
            'IdEspecialidadActual' => $this->servicioEgreso->IdEspecialidad,

            // 'IdServicioActual' => $this->ultimoServicio->IdServicio,
            // 'IdEspecialidadActual' => $this->ultimoServicio->servicio->IdEspecialidad,

            'ServicioActual' => $this->servicioEgreso->Nombre,

            'TipoNumeracion' => $this->paciente->tipoNumeracion->Descripcion,
            'Plan' => $this->fuenteFinanciamiento->Descripcion,
            'NroEstancias' => count($this->estancias),
            'LlegoAlServicio' => $ultimaEstancia->LlegoAlServicio,
            'IdUltimaEstancia' => $ultimaEstancia->IdEstanciaHospitalaria,

            // CALCULADOS
            'FechaHoraIngreso' => $this->FechaHoraIngreso,

            // RELACIONES
            'IdEstadoCuenta' => $this->cuenta->IdEstado,
            'estancias' => $this->estancias->map(function($estancia) {
                return [
                    'IdEstancia' => $estancia->IdEstanciaHospitalaria,
                    'Servicio' => $estancia->servicio->Nombre,
                ];
            }),

            'IdUsuarioCrea' => $this->cuenta->IdUsuarioCrea,
            'IdUsuarioModifica' => $this->cuenta->IdUsuarioModifica,

            'UsuarioCrea' => $this->cuenta->usuarioCrea->Usuario,
            'UsuarioModifica' => $this->cuenta->usuarioModifica->Usuario,
        ];
    }
}
