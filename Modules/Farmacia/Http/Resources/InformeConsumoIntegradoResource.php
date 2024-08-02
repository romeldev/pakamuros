<?php

namespace Modules\Farmacia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class InformeConsumoIntegradoResource extends JsonResource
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
            'IdProducto'        => $this->idProducto,
            'FechaVencimiento'  => $this->FechaVencimiento,
            'Cantidad'          => $this->Cantidad,
            'Precio'            => $this->Precio,
            'Total'             => $this->Total,
            'RegistroSanitario' => $this->RegistroSanitario,
            'DocumentoNumero'   => $this->DocumentoNumero,
            'Lote'              => trim($this->Lote),
            'Codigo'            => trim($this->Bien->Codigo),
            'TipoSalida'        => trim($this->TipoSalida->tipo),
            'Insumo'            => capitalize($this->Bien->Nombre),
        ];
    }
}
