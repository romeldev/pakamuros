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
        // $ultimaEstancia = $this->Estancias->sortByDesc('Secuencia')->first();
        $estancia = $this->EstanciaActual;
        $tieneCama = $estancia && $estancia->cama && $estancia->cama->exists;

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
            'TieneEgreso' => $this->TieneEgreso,

            // 'IdServicioActual' => $this->IdServicioEgreso,
            // 'IdEspecialidadActual' => $this->ServicioEgreso->IdEspecialidad,

            // 'IdServicioActual' => $this->ultimoServicio->IdServicio,
            // 'IdEspecialidadActual' => $this->ultimoServicio->servicio->IdEspecialidad,


            'TipoNumeracion' => $this->Paciente->TipoNumeracion->Descripcion,
            'Plan' => $this->FuenteFinanciamiento->Descripcion,
            'NroEstancias' => count($this->Estancias),


            'IdEstanciaActual' => $estancia->IdEstancia,
            'IdServicioActual' => $estancia->IdServicio,
            'ServicioActual' => $estancia->Servicio->Nombre,
            'LlegoAlServicio' => $estancia->LlegoAlServicio,
            'IdUltimaEstancia' => $estancia->IdEstanciaHospitalaria,
            'IdMedicoRecibe' => $estancia->IdMedicoRecibe,
            'IdEspecialidadActual' => $estancia->Servicio->IdEspecialidad,
            'Recibido' => $estancia->Recibido,
            'MedicoRecibe' => $estancia->MedicoRecibe->Empleado->ApellidosNombres,


            'IdEstado' => $this->IdEstadoAtencion,
            'Estado' => $this->Estado->Descripcion,
            'EstadoColor' => $this->Estado->Color,

            // CALCULADOS
            'FechaHoraIngreso' => $this->FechaHoraIngreso,
            'FechaHoraEgreso' => $this->FechaHoraEgreso,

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
            'TieneEgreso' => $this->TieneEgreso,

            //para validar si tiene cama asignada
            'TieneCama' => $tieneCama,
            'Cama' => $tieneCama ? [
                'IdCama' => $estancia->cama->IdTiposCama,
                'Nombre' => $estancia->cama->tipoCama->Descripcion,
                // Agrega otros campos de cama que necesites
            ] : null,

        ];
    }
}
