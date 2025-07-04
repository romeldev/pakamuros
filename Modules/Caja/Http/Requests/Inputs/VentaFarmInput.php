<?php

namespace Modules\Caja\Http\Requests\Inputs;

use Illuminate\Validation\ValidationException;
use Modules\Farmacia\Models\SaldoDetallado;

class VentaFarmInput
{
    public static function set($inputs): array
    {
        $idFarm = $inputs['idFarmacia'];
        if (!isset($idFarm)) return $inputs->all();

        $method = request()->method();
        $detalles = $inputs['detalles'];
        $tipoSalida = 1; //Venta
        $errors = [];
        if ($method === 'POST' || $method === 'PUT') {
            foreach ($detalles as $key => &$detalle) {
                //find saldos
                $saldos = SaldoDetallado::where('idAlmacen', $idFarm)
                    ->where('idProducto', $detalle['IdProducto'])
                    ->where('Lote', $detalle['Lote'])
                    ->whereDate('FechaVencimiento', $detalle['FechaVencimiento'])
                    ->where('RegistroSanitario', $detalle['RegistroSanitario'])
                    ->where('IdTipoSalidaBienInsumo', $tipoSalida)
                    ->Ordered()
                    ->lockForUpdate()
                    ->get();
                $cantActual = $saldos->sum('Cantidad');
                if ($cantActual < $detalle['Cantidad']) {
                    $errors["detalles.{$key}.Cantidad"] = "Cantidad insuficiente en el lote: {$detalle['Lote']} | Stock: {$cantActual}";
                }
                unset($detalle['saldos']);
                $detalle['DBSaldos'] = $saldos;
            }
            $inputs['detalles'] = $detalles;
        }
        if (count($errors) == 0) return $inputs->all();
        throw ValidationException::withMessages($errors);
    }
}
