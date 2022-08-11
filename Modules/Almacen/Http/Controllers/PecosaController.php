<?php

namespace Modules\Almacen\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Almacen\Models\SIGA\CentroCosto;
use Modules\Almacen\Models\SIGA\DetallePecosa;

class PecosaController extends Controller
{
    public function search($ano_eje, $pecosa)
    {
        $centro_costo = null;
        $detail = DetallePecosa::where('NRO_PECOSA', $pecosa)
            ->where('ANO_EJE', $ano_eje)->first();
        $detalles = DetallePecosa::where('NRO_PECOSA', $pecosa)
            ->where('ANO_EJE', $ano_eje)
            //->WhereCentroCostoIs($centro_costo)
            ->get()->transform(function ($item) {
                $detalle = $item->detalle_pedido;
                $bien = $detalle->bien;
                return [
                    'codigo'        => $bien->CodigoFlatten,
                    'ano_eje'       => $detalle->ano_eje,
                    'pecosa'        => $detalle->pecosa,
                    'TIPO_BIEN'     => $detalle->TIPO_BIEN,
                    'GRUPO_BIEN'    => $detalle->GRUPO_BIEN,
                    'CLASE_BIEN'    => $detalle->CLASE_BIEN,
                    'FAMILIA_BIEN'  => $detalle->FAMILIA_BIEN,
                    'ITEM_BIEN'     => $detalle->ITEM_BIEN,
                    'NOMBRE_BIEN'   => $bien->NOMBRE_ITEM,
                    'CENTRO_COSTO'  => $item->pedido->CENTRO_COSTO,
                    'unidad_medida' => $bien->unidad_medida->NOMBRE,
                    'cantidad'      => number_format($item->CANT_ATENDIDA, 2, '.', ''),
                    'cantidad_sol'  => number_format($detalle->CANT_SOLICITADA, 2, '.', ''),
                    'lote'          => $item->NRO_LOTE,
                    'nro_pedido'    => $item->NRO_PEDIDO,
                    'precio'        => $item->PRECIO_UNIT
                ];
            });

        if ($detail) {
            $centro_costo = $detail->pedido->centro_costo;
        }

        return compact('detalles', 'centro_costo');
    }

    public function centroCostoByYear(Request $request)
    {
        $centros_costo = CentroCosto::where('ANO_EJE', $request->year)
            ->WhereNotHaveChild()
            ->WhereIsActivo()
            ->orderBy('NOMBRE_DEPEND')
            ->DisplaySelect();

        return compact('centros_costo');
    }
}
