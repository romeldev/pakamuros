<?php

namespace Modules\ConsultaExterna\Http\Resources;

use App\SIGH\Models\Maestra\TipoReferencia;
use Illuminate\Http\Resources\Json\JsonResource;

class CitaShowResource extends JsonResource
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
            'Fecha' => $this->Fecha->format('Y-m-d'),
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
            'FechaReferencia' => $this->FechaReferencia? $this->FechaReferencia->format('Y-m-d') : null,
            'NombreSolicitante' => $this->NombreSolicitante,
            'Telefono' => $this->Telefono,


            //atencion
            'IdAtencion' =>  $this->Atencion->IdAtencion,
            'IdTipoServicio' =>  $this->Atencion->IdTipoServicio,
            'IdOrigenAtencion' =>  $this->Atencion->IdOrigenAtencion,
            'IdTipoFinanciamiento' =>  $this->Atencion->IdTipoFinanciamiento,
            'IdFuenteFinanciamiento' =>  $this->Atencion->idFuenteFinanciamiento,

            'IdTipoEdad' => $this->Atencion->IdTipoEdad,
            'Edad' => $this->Atencion->Edad,

            'IdTipoReferenciaOrigen' => $this->Atencion->DatosAdicionales->IdTipoReferenciaOrigen,
            'NroReferenciaOrigen' => $this->Atencion->DatosAdicionales->NroReferenciaOrigen,
            'IdEstablecimientoOrigen' => $this->Atencion->DatosAdicionales->IdTipoReferenciaOrigen==TipoReferencia::MINSA
                ? $this->Atencion->DatosAdicionales->IdEstablecimientoOrigen
                : $this->Atencion->DatosAdicionales->IdEstablecimientoNoMinsaOrigen,

            'IdSiaSis' => $this->Atencion->DatosAdicionales->IdSiaSis,

            'Paciente' => [
                'ApellidosNombres' => $this->Paciente->ApellidosNombres,
                'DocIdentidad' => $this->Paciente->DocIdentidad->Descripcion,
                'NroDocumento' => $this->Paciente->NroDocumento,
                'NroHistoria' => $this->Paciente->NroHistoria,
                'Sexo' => $this->Paciente->Sexo->Descripcion,
                'FechaNacimiento' => $this->Paciente->FechaNacimiento,
            ]
        ];
    }
}
