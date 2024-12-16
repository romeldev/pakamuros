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

        $ultimoMovimiento = [ // origen de hc
            "IdMovimiento"=> $this->ultimoMovimiento->IdMovimiento,
            "IdPaciente" => $this->ultimoMovimiento->IdPaciente,
            "IdServicioDestino" => $this->ultimoMovimiento->destino->IdServicio,
            "destino" => $this->destino
        ];
            
        return [
            'IdMovimiento' => $this->IdMovimiento,
            'IdPaciente' => $this->IdPaciente,
            "IdAtencion" => $this->IdAtencion,
            'FechaMovimiento'=>Carbon::parse($this->FechaMovimiento)->format('Y-m-d H:i:s'),
            'FechaCita'    => Carbon::parse($this->FechaMovimiento)->format('Y-m-d H:i:s'),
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
            'NroArchivo'  => $this->paciente->NroHistoriaClinica,
            'PacienteNombre' => $this->paciente->FullName,
            'UltimoMovimiento' => $ultimoMovimiento, //$this->ultimoMovimiento,//$ultimoMovimiento,
            'IdServicio'       => $destino['IdServicio'],
            'Servicio'   => $destino,
            'Motivo'    => $this->motivo,
            'EmpleadoTransporte' => $this->empleadoTransporte,
            'EmpleadoRecepcion' => $this->empleadoRecepcion,
            'EmpleadoArchivo' =>$this->empleadoArchivo,
            'EmpleadoArchivoNombres' =>$this->empleadoArchivo->ApellidosNombres,

        ];
    }
}
