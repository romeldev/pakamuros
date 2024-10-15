<?php

namespace App\Http\Resources\HC;

use Illuminate\Http\Resources\Json\JsonResource;

class MovResource extends JsonResource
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
            'id' => $this->IdMovimiento,
            'idAtencion' => $this->IdAtencion,
            'paciente' => needle($this->paciente)->FullName,
            // 'nroHC' => needle($this->paciente)->NroHistoriaClinica,
            'nroHC' => needle($this->paciente)->NroDocumento,
            'nroArchivo' => needle($this->paciente)->NroHistoriaClinica,
            'fechaMovimiento' => dateFormat($this->FechaMovimiento, 'd-m-Y H:i:s'),
            'origen' => needle($this->origen)->Nombre,
            'destino' => $this->destino->TipoServicio->Abreviatura ." - ". $this->destino->Nombre,
            'motivo' => $this->motivo->Descripcion,
            'observacion' => $this->Observacion,
            'empleadoArchivo' => needle($this->empleadoArchivo)->FullName,
            'fechaSolicitud' => $this->FechaCita ? dateFormat($this->FechaCita, 'd-m-Y H:i:s') : null,
            'movimientoDevolucion' => $this->MovimientoDevolucion,
            'devuelto' => $this->IsReturn ? null : ($this->MovimientoDevolucion ? 'SI' : 'NO'),
            'tiempoFuera' => $this->tiempoFuera,
            'vencido' => $this->funShowAlert($this->destino->TipoServicio),
        ];
        return parent::toArray($request);
    }
}
