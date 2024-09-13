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
        $destino  = [ // destino devolucion , siempre Archivo Clinico
            'IdServicio' => 48,
            'Nombre' => 'ARCHIVO CLINICO'
        ];
        /*$ultimoMovimiento = [ // origen de hc
            "IdMovimiento"=> $this->IdMovimiento,
            "IdPaciente" => $this->IdPaciente,
            "IdServicioDestino" => $this->destino->IdServicio,
            "destino" => $this->destino
        ];*/

        $ultimoMovimiento = [ // origen de hc
            "IdMovimiento"=> $this->ultimoMovimiento->IdMovimiento,
            "IdPaciente" => $this->ultimoMovimiento->IdPaciente,
            "IdServicioDestino" => $this->ultimoMovimiento->destino->IdServicio,
            "destino" => $this->destino
        ];
            
        return [
            'IdMovimiento' => $this->IdMovimiento,
            'paciente_id' => $this->IdPaciente,
            "atencion_id" => $this->IdAtencion,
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
            'hc'        => $this->paciente->NroHistoriaClinica,
            'pacienteNombre' => $this->paciente->FullName,
            'ultimoMovimiento' => $ultimoMovimiento, //$this->ultimoMovimiento,//$ultimoMovimiento,
            'servicio_id'       => $destino['IdServicio'],
            'servicio'   => $destino,
            'motivo'    => $this->motivo,
            'empleadoTransporte' => $this->empleadoTransporte,
            'empleadoRecepcion' => $this->empleadoRecepcion,
            'empleadoArchivo' =>$this->empleadoArchivo,
            'empleadoArchivoNombres' =>$this->empleadoArchivo->ApellidosNombres,

        ];
    }
}
