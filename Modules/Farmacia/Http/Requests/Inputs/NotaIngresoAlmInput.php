<?php

namespace Modules\Farmacia\Http\Requests\Inputs;

use App\Models\Parametros;
use Illuminate\Validation\ValidationException;
use Modules\Farmacia\Models\SaldoDetallado;

class NotaIngresoAlmInput
{
    public static function set($inputs): array
    {
        $method = request()->method();
        $detalles = $inputs['Detalles'];
        $prodIds = array_column($detalles, 'IdProducto');
        $idTipoSalida = array_unique(array_column($detalles, 'IdTipoSalidaBienInsumo'));
        /**PARAMETROS*/
        $inputs['Parametros'] = Parametros::getValues([
            220, //DiasMinDespacho
            347, //acepta saldos de VENTAS en opción INTERV.SANITARIAS para tipoSismed='Soporte','Estrategicos'
        ]);
        $param347 = $inputs['Parametros']->where('IdParametro', 347)->first()->ValorTexto === 'S';

        if (count($idTipoSalida) > 1) {
            throw new \Exception("No se puede realizar una Nota de Ingreso con diferentes tipos de salidas");
        }
        $idTipoSalida = reset($idTipoSalida) ?: null;
        if ($method === 'POST') {
            // $allSaldos = SaldoDetallado::WhereIsInput($inputs['IdAlmacenDestino'], $prodIds,  $idTipoSalida)->lockForUpdate()->get();
            foreach ($detalles as $key => &$detalle) {
                if (!isset($detalle['Lote'])) throw ValidationException::withMessages(["Detalles.$key.Lote" => "Lote es requerido"]);
                if (!isset($detalle['FechaVencimiento'])) throw  ValidationException::withMessages(["Detalles.$key.FechaVencimiento" => "FechaVencimiento es requerido"]);
                //find saldos
                $saldos = SaldoDetallado::WhereIsInputLote($inputs['IdAlmacenDestino'], $detalle['IdProducto'],  $detalle['Lote'], $detalle['FechaVencimiento'],  $detalle['IdTipoSalidaBienInsumo'])->Ordered()->lockForUpdate()->get();
                $detalle['DBSaldos'] = $saldos;
            }
            $inputs['Detalles'] = $detalles;
        }
        if ($method === 'DELETE') {
            foreach ($detalles as &$detalle) {
                //find saldos
                $saldos = SaldoDetallado::WhereFarmPuedeDispensarLote($inputs['IdAlmacenDestino'], $detalle['IdProducto'],  $detalle['Lote'], $detalle['FechaVencimiento'],  $param347,  $detalle['IdTipoSalidaBienInsumo'])->Ordered()->lockForUpdate()->get();
                $detalle['DBSaldos'] = $saldos;
            }
            $inputs['Detalles'] = $detalles;
        }
        return $inputs->all();
    }
}
