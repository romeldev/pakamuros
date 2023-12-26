<?php

namespace Modules\Farmacia\Http\Requests\Inputs;

use Illuminate\Support\Str;
use Modules\Farmacia\Models\SaldoDetallado;

class VentaInput
{
    public static function set($inputs): array
    {
        $detalles = $inputs['Detalles'];
        $prodIds = array_column($detalles, 'IdProducto');
        $allSaldos = SaldoDetallado::whereProductoIn($prodIds)->whereAlmacen($inputs['IdAlmacen'])
            ->WhereHasSaldo()->lockForUpdate()->get();
        foreach ($detalles as &$detalle) {
            //find saldos
            $saldos = $allSaldos->where('idProducto', $detalle['IdProducto']);
            $detalle['DBSaldos'] = $saldos;
        }
        $inputs['Detalles'] = $detalles;
        return $inputs->all();
    }
}
