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
            'FechaCreacion' => $this->FechaCreacion ? $this->FechaCreacion->format('Y-m-d H:i') : null,
            'idUsuario' => $this->idUsuario ?? 738,
            'nombreUsuario' => $this->usuario->Nombres . ' ' . $this->usuario->ApellidoPaterno. ' ' . $this->usuario->ApellidoMaterno,  // Nombres' en el modelo Empleado
            'idEstado' => $this->idEstado ?? -1,
            'TipoPaquete' => $this->TipoPaquete ?? 2,
            'nombrePuntoCarga' => $this->puntoCarga->Descripcion,
            'IdPuntoCarga' => $this->IdPuntoCarga,
            'Estado'  => $this->Estado,

            'Detalles' => FacturacionCatalogoPaquetesResource::collection($this->facturacionCatalogoPaquetes),
        ];
    }
}
