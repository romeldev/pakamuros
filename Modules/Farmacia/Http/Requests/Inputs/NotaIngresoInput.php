<?php

namespace Modules\Farmacia\Http\Requests\Inputs;

use Modules\Farmacia\Models\SaldoDetallado;

class NotaIngresoInput
{
    public static function set($inputs): array
    {
        $method = request()->method();
        $detalles = $inputs['Detalles'];
        $prodIds = array_column($detalles, 'IdProducto');
        $idTipoSalida = array_unique(array_column($detalles, 'IdTipoSalidaBienInsumo'));
        if (count($idTipoSalida) > 1) {
            throw new \Exception("No se puede realizar una Nota de Ingreso con diferentes tipos de salidas");
        }
        $idTipoSalida = reset($idTipoSalida) ? : null;
        if ($method === 'POST') {
            $allSaldos = SaldoDetallado::WhereIsInput($prodIds, $inputs['IdAlmacenDestino'], $idTipoSalida)->lockForUpdate()->get();
            foreach ($detalles as &$detalle) {
                //find saldos
                $saldos = $allSaldos->where('idProducto', $detalle['IdProducto']);
                $detalle['DBSaldos'] = $saldos;
            }
            $inputs['Detalles'] = $detalles;
        }
        if ($method === 'DELETE') {
            $allSaldos = SaldoDetallado::WhereFarmPuedeDispensar($prodIds, $inputs['IdAlmacen'], $idTipoSalida)->lockForUpdate()->get();
            foreach ($detalles as &$detalle) {
                //find saldos
                $saldos = $allSaldos->where('idProducto', $detalle['IdProducto']);
                $detalle['DBSaldos'] = $saldos;
            }
            $inputs['Detalles'] = $detalles;
        }
        return $inputs->all();
    }
}
