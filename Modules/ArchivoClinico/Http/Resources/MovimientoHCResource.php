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
            'paciente'  => $this->paciente,
            'pacienteNombre' => $this->paciente->ApellidoPaterno.' '.$this->paciente->ApellidoMaterno.' '.$this->paciente->PrimerNombre,
            'origen'    => $this->origen,
            'destino'   => $this->destino,
            'motivo'    => $this->motivo,
            'cita'      => $this->cita,
            "fecha_cita"        => $this->cita ? dateFormat($this->cita->Fecha->format('d-m-Y').' '.$this->cita->HoraInicio, 'd-m-Y H:i') : '',
            "fecha_solicitud"   => $this->cita ? dateFormat($this->cita->FechaSolicitud->format('d-m-Y').' '.$this->cita->HoraSolicitud, 'd-m-Y H:i') : '',
            'atencion' => $this->atencion,
            'empleadoTransporte' => [
                                        [
                                        'value' => $this->empleadoTransporte->IdEmpleado,
                                        'text' => $this->empleadoTransporte->ApellidoPaterno . ' ' . $this->empleadoTransporte->ApellidoMaterno .' '.$this->empleadoTransporte->Nombres,
                                        ]
                                    ],
            'empleadoRecepcion' => [
                                        [
                                        'value' => $this->empleadoRecepcion->IdEmpleado,
                                        'text' => $this->empleadoRecepcion->ApellidoPaterno . ' ' . $this->empleadoRecepcion->ApellidoMaterno .' '.$this->empleadoRecepcion->Nombres,
                                        ]
                                    ],
            'empleadoArchivo' =>$this->empleadoArchivo,
            'empleadoArchivoNombres' =>$this->empleadoArchivo->ApellidoPaterno.' '.$this->empleadoArchivo->ApellidoMaterno.' '.$this->empleadoArchivo->Nombres,

            

        ];
    }
}
