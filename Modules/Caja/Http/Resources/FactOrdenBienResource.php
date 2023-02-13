<?php

namespace Modules\Caja\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class FactOrdenBienResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        //get model name
        $model = class_basename($this->resource);
        $paciente = needle($this->paciente);
        $abrv = strtoupper(substr($this->puntoCarga->Descripcion, 0, 1));
        return [
            'Nro_PreVta' => $this->idPreventa.$abrv,
            'FechaCreacion' => dateFormat($this->FechaCreacion, 'Y-m-d'),
            'idComprobantePago' => $this->idComprobantePago,
            'idCuentaAtencion' => $this->idCuentaAtencion,
            'idEstadoFacturacion' => $this->idEstadoFacturacion,
            'idOrden' => $this->idOrden,
            'IdPaciente' => $this->IdPaciente,
            'idPreventa' => $this->idPreventa,
            'idPuntoCarga' => $this->idPuntoCarga,
            'idUsuario' => $this->idUsuario,
            'idUsuarioExonera' => $this->idUsuarioExonera,
            'ImporteExonerado' => $this->ImporteExonerado,
            'Descripcion' => $this->Descripcion,
            //PACIENTE
            'pacienteText' => $paciente->FullName,
            'idDocIdentidad' => $paciente->IdDocIdentidad,
            'NroDocumento' => $paciente->NroDocumento,
            "hc" => $paciente->NroHistoriaClinica,
        ];
    }
}
