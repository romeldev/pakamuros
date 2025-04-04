<?php

namespace Modules\ArchivoClinico\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class MovimientoHCResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'IdMovimiento' => $this->IdMovimiento,
            'IdPaciente' => $this->IdPaciente,
            'FechaMovimiento'=>Carbon::parse($this->FechaMovimiento)->format('Y-m-d H:i:s'),
            'IdMotivo' => $this->IdMotivo,
            'Observacion' => $this->Observacion,
            'IdServicioOrigen'=> $this->IdServicioOrigen,
            'IdServicioDestino'=> $this->IdServicioDestino,
            'NroFolios'=> $this->NroFolios,
            'IdEmpleadoArchivo'=> $this->IdEmpleadoArchivo,
            'IdEmpleadoTransporte' => $this->IdEmpleadoTransporte,
            'IdEmpleadoRecepcion'=> $this->IdEmpleadoRecepcion,
            'IdGrupoMovimiento'=> $this->IdGrupoMovimiento,
            'IdAtencion'=> $this->IdAtencion,
            'Paciente'  => $this->paciente,
            'PacienteNombre' => $this->paciente->FullName,
            'Origen'    => $this->origen,
            'Destino'   => $this->destino,
            'Motivo'    => $this->motivo,
            'Cita'      => $this->cita,
            "FechaCita"        => $this->cita ? dateFormat($this->cita->Fecha->format('d-m-Y').' '.$this->cita->HoraInicio, 'd-m-Y H:i') : '',
            "FechaSolicitud"   => $this->cita ? dateFormat($this->cita->FechaSolicitud->format('d-m-Y').' '.$this->cita->HoraSolicitud, 'd-m-Y H:i') : '',
            'Atencion' => $this->atencion,
            'EmpleadoTransporte' => [
                                        [
                                        'value' => optional($this->empleadoTransporte)->IdEmpleado,
                                        'text' => optional($this->empleadoTransporte)->ApellidosNombres,
                                        ]
                                    ],
            'EmpleadoRecepcion' => [
                                        [
                                        'value' => optional($this->empleadoRecepcion)->IdEmpleado,
                                        'text' => optional($this->empleadoRecepcion)->ApellidosNombres,
                                        ]
                                    ],
            'EmpleadoArchivo' =>$this->empleadoArchivo,
            'EmpleadoArchivoNombres' =>$this->empleadoArchivo->ApellidosNombres,

            

        ];
    }
}
