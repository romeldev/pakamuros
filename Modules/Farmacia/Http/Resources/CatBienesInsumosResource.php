<?php

namespace Modules\Farmacia\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class CatBienesInsumosResource extends JsonResource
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
            'PrecioUitCompra' => $this->PrecioUitCompra,
            'IdTipoSalidaBienInsumo' => $this->IdTipoSalidaBienInsumo,
            'StockMinimo' => $this->StockMinimo,
            'TipoProducto' => $this->TipoProducto,
            'Denominacion' => $this->Denominacion,
            'Concentracion' => $this->Concentracion,
            'Presentacion' => $this->Presentacion,
            'FormaFarmaceutica' => $this->FormaFarmaceutica,
            'MaterialEnvase' => $this->MaterialEnvase,
            'PresentacionEnvase' => $this->PresentacionEnvase,
            'Frabicante' => $this->Frabicante,
            'IdPaisOrigen' => $this->IdPaisOrigen,
            'Petitorio' => $this->Petitorio,
            'TipoProductoSismed' => $this->TipoProductoSismed,
            'CodigoSiga' => $this->CodigoSiga,


        ];
    }
}
