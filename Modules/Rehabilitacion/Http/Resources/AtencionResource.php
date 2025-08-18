<?php

namespace Modules\Rehabilitacion\Http\Resources;

use Carbon\Carbon;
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
        $ultimaEstancia = $this->Estancias->sortByDesc('Secuencia')->first();

        return [
            'IdAtencion' => $this->IdAtencion,

            'Procedimientos' => $this->procedimientos->map(function ($proc) {
                return [
                    'IdAtencionProcedimiento' => $proc->IdAtencionProcedimiento,
                    'Descripcion' => $proc->producto->Nombre ?? null,
                    'IdProducto' => $proc->IdProducto ?? null,
                    'IdAtencion' => $proc->IdAtencion ?? null,
                ];
            }),
            
            'IdCuentaAtencion' => $this->IdCuentaAtencion,
            'IdTipoServicio' => $this->IdTipoServicio,
            'IdPaciente' => $this->IdPaciente,
            'Paciente' => $this->Paciente->ApellidosNombres,
            'NroHistoriaClinica' => $this->Paciente->NroHistoriaClinica,
            'NroDocumento' => $this->Paciente->NroDocumento,
            'FechaNacimiento' => $this->Paciente->FechaNacimiento,
            'FechaNac' => Carbon::parse($this->Paciente->FechaNacimiento)->format('d/m/Y'),
            'TipoPaciente' => now()->diffInYears($this->Paciente->FechaNacimiento) >= 15 ? 'Adulto' : 'Pediátrico',
            'FechaIngreso' => $this->FechaIngreso,
            'FechaEgreso' => $this->FechaEgreso,

            'IdServicioActual' => $this->IdServicioEgreso,
            'IdEspecialidadActual' => $this->ServicioEgreso->IdEspecialidad,
            'ServicioActual' => $this->ServicioEgreso->Nombre ?? $this->servicioIngreso->Nombre,

            'TipoNumeracion' => $this->Paciente->TipoNumeracion->Descripcion,
            'Plan' => $this->FuenteFinanciamiento->Descripcion,
            'LlegoAlServicio' => $this->estanciaActual->LlegoAlServicio,
            'IdEstanciaActual' => $this->estanciaActual->IdEstanciaHospitalaria,

            // CALCULADOS
            'FechaHoraIngreso' => $this->FechaHoraIngreso,
            'EstadoHis' =>  $this->HisAtencion->Estado,

            // RELACIONES
            'IdEstadoCuenta' => $this->Cuenta->IdEstado,
            'EstadoCuenta' => $this->Cuenta->Estado->Descripcion,
            'EstadoCuentaColor' => $this->Cuenta->Estado->Color,

            'Estancias' => $this->Estancias->map(function($estancia) {
                return [
                    'IdEstancia' => $estancia->IdEstanciaHospitalaria,
                    'Servicio' => $estancia->Servicio->Nombre,
                ];
            }),

            'IdUsuarioCrea' => $this->Cuenta->IdUsuarioCrea,
            'IdUsuarioModifica' => $this->Cuenta->IdUsuarioModifica,
            // 'UsuarioCrea' => $this->Cuenta->UsuarioCrea->ApellidosNombres,
            // 'UsuarioModifica' => $this->Cuenta->UsuarioModifica->Usuario,

            'TieneAlta' => $this->TieneAlta,
        ];
    }
}
