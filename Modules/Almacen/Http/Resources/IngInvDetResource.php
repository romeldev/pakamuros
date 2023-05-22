<?php

namespace Modules\Almacen\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Almacen\Models\SIGA\CatalogoBienServicio;

class IngInvDetResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        $bien =  $this->bien;
        $ingreso_inventario =  $this->ingreso_inventario;
        return [
          'CENTRO_COSTO' => $ingreso_inventario->centro_costo,
          'CLASE_BIEN' => $this->CLASE_BIEN,
          'FAMILIA_BIEN' => $this->FAMILIA_BIEN,
          'GRUPO_BIEN' => $this->GRUPO_BIEN,
          'ITEM_BIEN' => $this->ITEM_BIEN,
          'NOMBRE_BIEN' => $bien->NOMBRE_ITEM,
          'TIPO_BIEN' => $this->TIPO_BIEN,
          'ano_eje' => $ingreso_inventario->ano_eje,
          'cantidad' => $this->cantidad,
          'cantidad_sol' => null,
          'lote' => $this->lote,
          'nro_pedido' => null,
          'pecosa' => $ingreso_inventario->pecosa,
          'precio' => $this->precio,
          'unidad_medida' => $bien->unidad_medida,
        ];
        return parent::toArray($request);
    }
}
