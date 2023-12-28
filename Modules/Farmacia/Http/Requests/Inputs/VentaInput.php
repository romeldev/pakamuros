<?php

namespace Modules\Farmacia\Http\Requests\Inputs;

use App\Models\Parametros;
use Illuminate\Support\Str;
use Modules\Farmacia\Models\SaldoDetallado;

class VentaInput
{
    public static function set($inputs): array
    {
        $detalles = $inputs['Detalles'];
        $prodIds = array_column($detalles, 'IdProducto');
        $idTipoSalida = 1; //Venta
        $allSaldos = SaldoDetallado::WhereFarmPuedeDispensar($prodIds, $inputs['IdAlmacen'], $idTipoSalida)->lockForUpdate()->get();
        foreach ($detalles as &$detalle) {
            //find saldos
            $saldos = $allSaldos->where('idProducto', $detalle['IdProducto']);
            $detalle['DBSaldos'] = $saldos;
        }
        $inputs['Detalles'] = $detalles;
        $inputs['Parametros'] = Parametros::getValues([220, 225, 226, 227, 245, 347]);
        return $inputs->all();
    }
}
