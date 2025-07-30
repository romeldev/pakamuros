<?php

namespace Modules\ConsultaExterna\Http\Resources;

use App\SIGH\Models\Maestra\OrigenAtencion;
use Illuminate\Http\Resources\Json\JsonResource;

class BuscarCitaResource extends JsonResource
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
            'FechaReferencia' => $this->FechaReferencia,


            'IdCuenta' => $this->Atencion->IdCuenta,
            'TipoFinanciamiento' => $this->Atencion->TipoFinanciamiento->Descripcion,

            'NroHistoria' => $this->Paciente->NroHistoria,
            'ApellidosNombres' => $this->Paciente->ApellidosNombres,
            'UsuarioCrea' => $this->Atencion->Cuenta->UsuarioCrea->Abreviatura,
            'UsuarioCreaCompleto' => $this->Atencion->Cuenta->UsuarioCrea->ApellidosNombres,
            'Atendido' => $this->Atencion->FechaEgreso ? true : false,
            'CitadoRefcon' => isset($this->Atencion->DatosAdicionales->CitaRefcon->IdRecibirCita),
            'EsOrigenReferencia' => $this->Atencion->IdOrigenAtencion == OrigenAtencion::CONSULTA_EXTERNA_REFERENCIA,
            'GeneraCitaRefcon' => $this->Atencion->ServicioIngreso->GeneraCitaRefcon,
        ];
    }
}
