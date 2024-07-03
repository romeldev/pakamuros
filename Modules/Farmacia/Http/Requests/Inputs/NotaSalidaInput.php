<?php

namespace Modules\Farmacia\Http\Requests\Inputs;

use App\Models\Parametros;
use Modules\Farmacia\Models\NotaSalida;
use Modules\Farmacia\Models\SaldoDetallado;

class NotaSalidaInput
{
    public static function set($inputs): array
    {
        $method = request()->method();
        $detalles = $inputs['Detalles'];
        $prodIds = array_column($detalles, 'IdProducto');
        $idTipoSalida = 1; //Venta
        /**PARAMETROS*/
        $inputs['Parametros'] = Parametros::getValues([
            220, //DiasMinDespacho
            347, //acepta saldos de VENTAS en opción INTERV.SANITARIAS para tipoSismed='Soporte','Estrategicos'
        ]);
        $param347 = $inputs['Parametros']->where('IdParametro', 347)->first()->ValorTexto === 'S';

        if ($method === 'POST') {
            foreach ($detalles as &$detalle) {
                //find saldos
                $saldos = SaldoDetallado::WhereFarmPuedeDispensarLote($inputs['IdAlmacenOrigen'], $detalle['IdProducto'],  $detalle['Lote'], $detalle['FechaVencimiento'],  $param347,  $detalle['IdTipoSalidaBienInsumo'])->Ordered()->lockForUpdate()->get();
                $detalle['DBSaldos'] = $saldos;
            }
            $inputs['Detalles'] = $detalles;
        }
        if ($method === 'DELETE') {
            $salida = NotaSalida::where('MovNumero', $inputs['MovNumero'])->first();
            $generaNIAuto = $salida->generNIenFormaAutomatica();
            foreach ($detalles as &$detalle) {
                //find saldos
                $saldos = SaldoDetallado::WhereIsInputLote($inputs['IdAlmacenOrigen'], $detalle['IdProducto'],  $detalle['Lote'], $detalle['FechaVencimiento'],  $detalle['IdTipoSalidaBienInsumo'])->Ordered()->lockForUpdate()->get();
                $detalle['DBSaldos'] = $saldos;
                if (!$generaNIAuto) continue;
                $saldosNI = SaldoDetallado::WhereFarmPuedeDispensarLote($inputs['IdAlmacenDestino'], $detalle['IdProducto'],  $detalle['Lote'], $detalle['FechaVencimiento'],  $param347,  $detalle['IdTipoSalidaBienInsumo'])->Ordered()->lockForUpdate()->get();
                $detalle['DBSaldosNI'] = $saldosNI;
                // dd($saldos->toArray(), $saldosNI->toArray(), $inputs['IdAlmacenDestino'], $detalle['IdProducto'],  $detalle['Lote'], $detalle['FechaVencimiento'],  $param347,  $detalle['IdTipoSalidaBienInsumo']);
            }
            $inputs['Detalles'] = $detalles;
        }
        return $inputs->all();
    }
}
