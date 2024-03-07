<?php

namespace Modules\ConsultaExterna\Http\Resources;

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
        return [
            'IdCita' => $this->IdCita,
            'Fecha' => $this->Fecha->format('d/m/Y'),
            'HoraInicio' => $this->HoraInicio,
            'HoraFin' => $this->HoraFin,
            'IdPaciente' => $this->IdPaciente,
            'IdEstadoCita' => $this->IdEstadoCita,
            'IdAtencion' => $this->IdAtencion,
            'IdMedico' => $this->IdMedico,
            'IdEspecialidad' => $this->IdEspecialidad,
            'IdServicio' => $this->IdServicio,
            'IdProgramacion' => $this->IdProgramacion,
            'IdProducto' => $this->IdProducto,
            'FechaSolicitud' => $this->FechaSolicitud,
            'HoraSolicitud' => $this->HoraSolicitud,
            'EsCitaAdicional' => $this->EsCitaAdicional,
            'FechaReferencia' => $this->FechaReferencia,
            'ServicioNombre'    => $this->servicio->Nombre,


            'IdCuenta' => $this->Atencion->IdCuenta,
            'Especialidad' => $this->Especialidad->Nombre,
            //'TipoFinanciamiento' => $this->Atencion->TipoFinanciamiento->Descripcion,

            'NroHistoria' => $this->Paciente->NroDocumento,
            'ApellidosNombres' => $this->Paciente->ApellidosNombres,
        ];
    }
}
