<?php

namespace Modules\ConsultaExterna\Http\Resources;

use Carbon\Carbon;
use Modules\Programacion\Models\Consultorio;
use Illuminate\Http\Resources\Json\JsonResource;

class BuscarCitaTransferResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {   
        $servicioOrigen = Consultorio::find($request->servicioOrigen);

        $codigoServicioRenaes   = $servicioOrigen->codigoServicioRenaes;
        $tiempoPromedioAtencion = $servicioOrigen->TiempoPromedioAtencion;
        return [
            'IdCita'                    => $this->IdCita,
            'Fecha'                     => $this->Fecha->format('d/m/Y'),
            'EstadoFecha'               => $this->Fecha >=  Carbon::today() ? true : false,
            'HoraInicio'                => $this->HoraInicio,
            'HoraFin'                   => $this->HoraFin,
            'IdPaciente'                => $this->IdPaciente,
            'IdEstadoCita'              => $this->IdEstadoCita,
            'IdAtencion'                => $this->IdAtencion,
            'IdMedico'                  => $this->IdMedico,
            'IdEspecialidad'            => $this->IdEspecialidad,
            'EstadoEspecialidad'        => $this->IdEspecialidad == $request->especialidadId ? true : false,
            'IdServicio'                => $this->IdServicio,
            'IdProgramacion'            => $this->IdProgramacion,
            'IdProducto'                => $this->IdProducto,
            'FechaSolicitud'            => $this->FechaSolicitud,
            'HoraSolicitud'             => $this->HoraSolicitud,
            'EsCitaAdicional'           => $this->EsCitaAdicional,
            'FechaReferencia'           => $this->FechaReferencia,
            'ServicioNombre'            => $this->servicio->Nombre,

            'EstadoCodigoServicioRenaes'    => $this->servicio->codigoServicioRenaes == $codigoServicioRenaes ? true : false,
            'EstadoTiempoPromedioAtencion'  => $this->servicio->TiempoPromedioAtencion == $tiempoPromedioAtencion ? true : false,

            'IdCuenta'                  => $this->Atencion->IdCuenta,
            'IdRecetaV'                  => $this->Atencion->IdRecetaV,
            'Especialidad'              => $this->Especialidad->Nombre,
            'FechaEgreso'               => $this->Atencion->FechaEgreso ? true : false,
            'Triaje'                    => isset($this->atencionCe->TriajeFecha) ? true : false,
            //'TipoFinanciamiento' => $this->Atencion->TipoFinanciamiento->Descripcion,

            'NroHistoria' => $this->Paciente->NroDocumento,
            'ApellidosNombres' => $this->Paciente->ApellidosNombres,
        ];
    }
}
