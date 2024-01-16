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
        $ultimaEstancia = $this->Estancias->sortByDesc('Secuencia')->first();

        return [
            'IdAtencion' => $this->IdAtencion,
            'IdCuentaAtencion' => $this->IdCuentaAtencion,
            'IdTipoServicio' => $this->IdTipoServicio,
            'IdPaciente' => $this->IdPaciente,
            'Paciente' => $this->Paciente->ApellidosNombres,
            'NroHistoriaClinica' => $this->Paciente->NroHistoriaClinica,
            'NroDocumento' => $this->Paciente->NroDocumento,
            'FechaNacimiento' => $this->Paciente->FechaNacimiento,
            'FechaIngreso' => $this->FechaIngreso,
            'FechaEgreso' => $this->FechaEgreso,

            'IdServicioActual' => $this->IdServicioEgreso,
            'IdEspecialidadActual' => $this->ServicioEgreso->IdEspecialidad,

            // 'IdServicioActual' => $this->ultimoServicio->IdServicio,
            // 'IdEspecialidadActual' => $this->ultimoServicio->servicio->IdEspecialidad,

            'ServicioActual' => $this->ServicioEgreso->Nombre,

            'TipoNumeracion' => $this->Paciente->TipoNumeracion->Descripcion,
            'Plan' => $this->FuenteFinanciamiento->Descripcion,
            'NroEstancias' => count($this->Estancias),
            'LlegoAlServicio' => $ultimaEstancia->LlegoAlServicio,
            'IdUltimaEstancia' => $ultimaEstancia->IdEstanciaHospitalaria,

            'IdEstado' => $this->IdEstadoAtencion,
            'Estado' => $this->Estado->Descripcion,
            'EstadoColor' => $this->Estado->Color,

            // CALCULADOS
            'FechaHoraIngreso' => $this->FechaHoraIngreso,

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

            'UsuarioCrea' => $this->Cuenta->UsuarioCrea->ApellidosNombres,
            // 'UsuarioModifica' => $this->Cuenta->UsuarioModifica->Usuario,

            'IdTipoFinanciamiento' => $this->IdTipoFinanciamiento,
            'IdFuenteFinanciamiento' => $this->idFuenteFinanciamiento,

            'IdFua' => $this->Fua->IdFua,

            'NumeroHistoria' => $this->Paciente->NumeroHistoria,
            'NumeroArchivo' => $this->Paciente->NumeroArchivo,
        ];
    }
}
