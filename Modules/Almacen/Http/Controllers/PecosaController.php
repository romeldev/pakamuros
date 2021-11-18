<?php

namespace Modules\Almacen\Http\Controllers;

use App\Http\Controllers\Controller;
use Modules\Almacen\Models\CentroCosto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Almacen\Models\SIGA\DetallePecosa;

class PecosaController extends Controller
{
    public function search($ano_eje, $pecosa)
    {
        $detalles = DetallePecosa::where('NRO_PECOSA', $pecosa)
            ->where('ANO_EJE', $ano_eje)->get()->transform(function ($item) {
                $pedido = $item->detalle_pedido;
                //dd($item->toArray());
                return [
                    'ano_eje'       => $pedido->ano_eje,
                    'pecosa'        => $pedido->pecosa,
                    'TIPO_BIEN'     => $pedido->TIPO_BIEN,
                    'GRUPO_BIEN'    => $pedido->GRUPO_BIEN,
                    'CLASE_BIEN'    => $pedido->CLASE_BIEN,
                    'FAMILIA_BIEN'  => $pedido->FAMILIA_BIEN,
                    'ITEM_BIEN'     => $pedido->ITEM_BIEN,
                    'NOMBRE_BIEN'   => $pedido->bien->NOMBRE_ITEM,
                    'unidad_medida' => $pedido->bien->unidad_medida->NOMBRE,
                    'cantidad'      => number_format($item->CANT_ATENDIDA, 2,'.',''),
                    'cantidad_sol'  => number_format($pedido->CANT_SOLICITADA, 2,'.',''),
                    'lote'          => $item->NRO_LOTE,
                    'nro_pedido'    => $item->NRO_PEDIDO,
                    'precio'        => $item->PRECIO_UNIT
                ];
            });

        return compact('detalles');
    }
}
