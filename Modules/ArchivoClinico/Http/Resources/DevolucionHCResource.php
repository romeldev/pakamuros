<?php

namespace Modules\ArchivoClinico\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class DevolucionHCResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {   
        $destino  = [
            'IdServicio' => 48,
            'Nombre' => 'ARCHIVO CLINICO'
        ];
        $ultimo = [
            "IdMovimiento"=> $this->IdMovimiento,
            "IdPaciente" => $this->IdPaciente,
            "IdServicioDestino" => $this->destino->IdServicio,
           //"FechaMovimiento": "2023-12-26T21:40:00.000000Z",
            "destino" => $this->destino
        ];
            
        return [
            'IdMovimiento' => $this->IdMovimiento,
            'paciente_id' => $this->IdPaciente,
            'FechaMovimiento'=>Carbon::parse($this->FechaMovimiento)->format('Y-m-d H:i:s'),
            'fecha_cita'    => Carbon::parse($this->FechaMovimiento)->format('Y-m-d H:i:s'),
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
            'hc'                => $this->paciente->NroHistoriaClinica,
            'pacienteNombre' => $this->paciente->ApellidoPaterno.' '.$this->paciente->ApellidoMaterno.' '.$this->paciente->PrimerNombre,
            //'origen'    => $this->origen,
            'ultimoMovimiento' => $ultimo,
            'servicio_id'       => $destino['IdServicio'],
            //'destino'   => $destino,
            'servicio'   => $destino, ///
            'motivo'    => $this->motivo,
            'empleadoTransporte' => $this->empleadoTransporte,
            'empleadoRecepcion' => $this->empleadoRecepcion,
            'empleadoArchivo' =>$this->empleadoArchivo,
            //'ultimoMovimiento' => $this->ultimoMovimiento,
            'empleadoArchivoNombres' =>$this->empleadoArchivo->ApellidoPaterno.' '.$this->empleadoArchivo->ApellidoMaterno.' '.$this->empleadoArchivo->Nombres,

        ];
    }
}
