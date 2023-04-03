<?php

namespace Modules\Caja\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class GestionResource extends JsonResource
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
            'IdGestionCaja' => $this->IdGestionCaja,
            'IdCaja' => $this->IdCaja,
            'cajaText' => $this->caja->Descripcion,
            'IdTurno' => $this->IdTurno,
            'turnoText' => $this->turno->Descripcion,
            'IdTipoComprobante' => $this->caja->idTipoComprobante,
            'ImpresoraDefault' => $this->caja->ImpresoraDefault,
            'IdCajero' => $this->IdCajero,
            'cajeroText' => $this->cajero->FullName,
            'FechaApertura' => $this->FechaApertura->format('d-m-Y H:i:s'),
            'FechaCierre' => $this->FechaCierre ? $this->FechaCierre->format('d-m-Y H:i:s') : null,
            'TotalCobrado' => $this->TotalCobrado,
            'EstadoLote' => $this->EstadoLote,
            'documentos' => DocumentResource::collection($this->caja->documentos),
        ];
    }
}
