<?php

namespace Modules\Common\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class FactCatalogoPaqueteResource extends JsonResource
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
            'idFactPaquete' => $this->idFactPaquete,
            'Codigo' => $this->Codigo,
            'Descripcion' => $this->Descripcion,
            'idTipoFinanciamiento' => $this->idTipoFinanciamiento ?? 1,
            'FechaCreacion' => $this->FechaCreacion ?? now()->format('Y-m-d H:i:s'),
            'idUsuario' => $this->idUsuario ?? 738,
            'idEstado' => $this->idEstado ?? -1,
            'TipoPaquete' => $this->TipoPaquete ?? 2,
            'IdPuntoCarga' => $this->IdPuntoCarga,

            'Detalles' => FacturacionCatalogoPaquetesResource::collection($this->facturacionCatalogoPaquetes),
        ];
    }
}
