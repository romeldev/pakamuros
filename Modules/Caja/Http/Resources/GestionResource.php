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
            'caja' => $this->caja->Descripcion,
            'IdTurno' => $this->IdTurno,
            'turno' => $this->turno->Descripcion,
            'IdCajero' => $this->IdCajero,
            'cajero' => $this->cajero->FullName,
            'fecha_apertura' => $this->FechaApertura->format('d-m-Y H:i:s'),
            'fecha_cierre' => $this->FechaCierre ? $this->FechaCierre->format('d-m-Y H:i:s') : null,
            'total_cobrado' => $this->TotalCobrado,
            'estado_lote' => $this->EstadoLote,
        ];
    }
}
