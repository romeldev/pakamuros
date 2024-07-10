<?php

namespace Modules\Farmacia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class OrdenCompraItemResource extends JsonResource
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
            'AnoEje'                => $this->ANO_EJE,
            'SecEjec'               => $this->SEC_EJEC,
            'NroOrden'              => $this->NRO_ORDEN,
            'TipoBien'              => $this->TIPO_BIEN,
            'CantItem'              => $this->CANT_ITEM,
            'CantRecibida'          => $this->CANT_RECIBIDA,
            'PrecUnitMoneda'        => $this->PREC_UNIT_MONEDA,
            'PrecTotalMoneda'       => $this->PREC_TOT_MONEDA,
            'UnidadMedidaId'        => $this->UNIDAD_MEDIDA,
            'UnidadMedida'          => $this->UnidadMedida->NOMBRE,
            'Bien'                  => [
                'TipoBien'      => $this->Bien->TIPO_BIEN,
                'GrupoBien'     => $this->Bien->GRUPO_BIEN,
                'ClaseBien'     => $this->Bien->CLASE_BIEN,
                'FamiliaBien'   => $this->Bien->FAMILIA_BIEN,
                'ItemBien'      => $this->Bien->ITEM_BIEN,
                'Nombre'        => $this->Bien->NOMBRE_ITEM,
                'InsumoFarm'    => $this->getInsumo(),
            ],
        ];
    }

    private function getInsumo(){
        if (!$this->Bien->InsumoFarm) return null;
        $InsumoFarm = $this->Bien->InsumoFarm;
        return [
            'IdProducto' => $InsumoFarm->IdProducto,
            'Codigo' => $InsumoFarm->Codigo,
            'Nombre' => $InsumoFarm->Nombre,
            'PrecioCompra' => $InsumoFarm->PrecioCompra,
            'PrecioDistribucion' => $InsumoFarm->PrecioDistribucion,
            'PrecioDonacion' => $InsumoFarm->PrecioDonacion,
            'PrecioUltCompra' => $InsumoFarm->PrecioUltCompra,
            'IdTipoSalidaBienInsumo' => $InsumoFarm->idTipoSalidaBienInsumo,
        ];
    }
}
