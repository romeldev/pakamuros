<?php

namespace Modules\Common\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CatalogoBienInsumoResource extends JsonResource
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
            'IdProducto' => $this->IdProducto,
            'Codigo' => $this->Codigo,
            'Nombre' => $this->Nombre,
            'NombreComercial' => $this->NombreComercial,
            'IdGrupoFarmacologico' => $this->IdGrupoFarmacologico,
            'IdSubGrupoFarmacologico' => $this->IdSubGrupoFarmacologico,
            'IdPartida' => $this->IdPartida,
            'IdCentroCosto' => $this->IdCentroCosto,
            'PrecioCompra' => $this->PrecioCompra,
            'PrecioDistribucion' => $this->PrecioDistribucion,
            'PrecioDonacion' => $this->PrecioDonacion,
            'PrecioUltCompra' => $this->PrecioUltCompra,
            'IdTipoSalidaBienInsumo' => $this->idTipoSalidaBienInsumo,
            'StockMinimo' => $this->StockMinimo,
            'TipoProducto' => $this->TipoProducto,
            'Denominacion' => $this->Denominacion,
            'Concentracion' => $this->Concentracion,
            'Presentacion' => $this->Presentacion,
            'FormaFarmaceutica' => $this->FormaFarmaceutica,
            'MaterialEnvase' => $this->MaterialEnvase,
            'PresentacionEnvase' => $this->PresentacionEnvase,
            'Fabricante' => $this->Fabricante,
            'IdPaisOrigen' => $this->IdPaisOrigen,
            'Petitorio' => $this->Petitorio,
            'TipoProductoSismed' => $this->TipoProductoSismed,
            'EsPaquete' => $this->esPaquete,
            'TipoProductoDescripcion' => $this->TipoProductoDescripcion,
            'CodigoSiga' => $this->CodigoSiga,
            'Estado' => $this->Estado,

            'Precios' => $this->Precios,
            'EsControlado' => $this->EsControlado,
        ];
    }
}
