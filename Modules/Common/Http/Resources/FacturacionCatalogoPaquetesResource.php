<?php

namespace Modules\Common\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class FacturacionCatalogoPaquetesResource extends JsonResource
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
            'idPuntoCarga' => $this->idPuntoCarga,
            'idProducto' => $this->idProducto,
            'CodigoDet' => $this->getCodigo(), //catalogoBienInsumo ? $this->catalogoBienInsumo->Codigo : null, // Verificación explícita
            'Cantidad' => $this->Cantidad,
            // 'Precio' => $this->Precio,
            'Precio' => number_format($this->Precio, 3, '.', ''), // Formateo a 2 decimales
            'Importe' => $this->Importe,
            'idFactPaquete' => $this->idFactPaquete,
            'nombreProducto' => $this->getNombre(), // Método para obtener el nombre correcto basado en idPuntoCarga
        ];
    }

    private function getNombre()
    {
        if ($this->idPuntoCarga == 5) { // Condición basada en idPuntoCarga
            return $this->catalogoBienInsumo->Nombre ?? null; // Si es 5, obtiene el Nombre de CatalogoBienInsumo
        } else {
            return $this->catalogoServicio->Nombre ?? null; // De lo contrario, obtiene el Nombre de CatalogoServicio
        }
    }
    private function getCodigo()
    {
        if ($this->idPuntoCarga == 5) { // Condición basada en idPuntoCarga
            return $this->catalogoBienInsumo->Codigo ?? null; // Si es 5, obtiene el Codigo de CatalogoBienInsumo
        } else {
            return $this->catalogoServicio->Codigo ?? null; // De lo contrario, obtiene el Codigo de CatalogoServicio
        }
    }
}
