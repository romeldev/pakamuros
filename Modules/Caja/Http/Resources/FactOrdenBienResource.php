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
            'Nro_PreVta'           => $this->idPreventa.$abrv,
            'FechaCreacion'        => dateFormat($this->FechaCreacion, 'Y-m-d'),
            'IdComprobantePago'    => $this->idComprobantePago,
            'IdCuentaAtencion'     => $this->idCuentaAtencion,
            'IdEstadoFacturacion'  => $this->idEstadoFacturacion,
            'IdOrden'              => $this->idOrden,
            'IdTipoOrden'          => 2,
            'IdPaciente'           => $this->IdPaciente,
            'IdPreventa'           => $this->idPreventa,
            'IdPuntoCarga'         => $this->idPuntoCarga,
            'IdUsuario'            => $this->idUsuario,
            'IdUsuarioExonera'     => $this->idUsuarioExonera,
            'ImporteExonerado'     => $this->ImporteExonerado ?? 0,
            'Descripcion'          => $this->Descripcion,
            //PACIENTE
            'IdFactDocIdent'       => $this->preventa->IdFactDocIdent ?? null,
            'DocIdentidadExt'      => $this->preventa->DocIdentidadExt ?? null,
            'PacienteExt'          => $this->preventa->PacienteExt ?? null,
            'PacienteText'         => $paciente->FullName,
            'IdDocIdentidad'       => $paciente->IdDocIdentidad,
            'NroDocumento'         => $paciente->NroDocumento,
            "NroHistoriaClinica"   => $paciente->NroHistoriaClinica,
        ];
    }
}
