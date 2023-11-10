<?php

namespace Modules\Farmacia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class VentaResource extends JsonResource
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
            'MovNumero'             => $this->movNumero,
            'MovTipo'               => $this->movTipo,
            'IdTipoFinanciamiento'  => $this->idTipoFinanciamiento,
            'TipoFinanciamiento'    => $this->tipoFinanciamiento->Descripcion,
            'IdFuenteFinanciamiento'=> $this->idFuenteFinanciamiento,
            'IdCuentaAtencion'      => $this->idCuentaAtencion,
            'IdPreVenta'            => $this->idPreVenta,
            'IdCuentaAtencion'      => $this->idCuentaAtencion,
            'Paciente'              => optional($this->paciente)->FullName,
            'NroHistoriaClinica'    => optional($this->paciente)->NroHistoriaClinica,
            'Movimiento'            => $this->movimiento,
            'FechaCreacion'         => $this->movimiento->fechaCreacion->format('Y-m-d H:i'),
            'DocumentoNumero'       => $this->movimiento->DocumentoNumero,
            'Estado'                => $this->movimiento->estado->Estado,
            'Usuario'               => $this->movimiento->empleado->FullName,
            'Total'                 => $this->movimiento->Total,
            'FarmaciaOrigen'        => $this->movimiento->origen->descripcion,
        ];
    }
}
