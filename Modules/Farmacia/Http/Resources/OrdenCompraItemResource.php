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
            'MovAlmacenDetalle' => $this->detalle(),
        ];
    }

    private function getInsumo()
    {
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

    private function detalle()
    {
        $item = $this->MovAlmacenDetalle;
        return [
            'Especificaciones' => $item->especificaciones,
            'Parts' => $this->extraerDatos($item->especificaciones),
        ];
    }

    private function extraerDatos($texto)
    {
        // $pattern = '/(?:L|LOTE|L\.T|L\.T\.)\s*:\s*([A-Z0-9]+)[\s\-]+(?:FV|FVC|F\/V|F\.V|F\.V\.)\s*:\s*((?:\d{2}\/\d{4})|(?:\d{2}\/\d{2}\/\d{4}))[\s\-]+(?:RS|R\.S|R\.S\.|R\/S)\s*:\s*([A-Z0-9]+)/i';
        $pattern = '/(?:LOTE|L\.T|L\.T\.|L)\.?\s*:?\s*([A-Z0-9\.]+)[\s\-]+(?:FV|FVC|F\/V|F\.V|F\.V\.)\.?\s*:?\s*((?:\d{2}[\/\.]\d{4})|(?:\d{2}[\/\.]\d{2}[\/\.]\d{4}))[\s\-]+(?:RS|R\.S|R\.S\.|R\/S)\.?\s*:?\s*([A-Z0-9\.]+)/i';
        preg_match_all($pattern, $texto, $matches, PREG_SET_ORDER);

        $resultados = [];

        foreach ($matches as $match) {
            $resultados[] = [
                'Lote' => $match[1] ?? null,
                'FV' => $match[2] ?? null,
                'RS' => $match[3] ?? null,
            ];
        }

        return $resultados;
    }
}
