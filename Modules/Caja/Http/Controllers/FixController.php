<?php

namespace Modules\Caja\Http\Controllers;

use Illuminate\Routing\Controller;
use Modules\Caja\Models\CajaComprobantePago;
use Modules\Caja\Models\ComprobanteDetalle;

class FixController extends Controller
{
    public function detalles()
    {
        ini_set('memory_limit', '-1');
        set_time_limit(0);
        $records = CajaComprobantePago::query()
            // ->limit(10000)
            ->whereDoesntHave('DetallesPago')
            ->orderBy('FechaCobranza', 'desc')
            ->get();

        foreach ($records as $record) {
            $detalles = $record->detalles;
            $newDetalles = collect([]);
            //DETAILS
            foreach ($detalles as $key => $row) {
                $Cantidad = $row->Cantidad ?? $row->cantidad;
                $PrecioUni = $row->PrecioUnitario;
                $SubTotal = $Cantidad * $PrecioUni;
                $newDetalles->push(new ComprobanteDetalle([
                    'IdComprobantePago' => $record->IdComprobantePago,
                    'Tipo' => $record->EsFArmacia ? 'B' : 'S',
                    'IdProducto' => $row->idProducto ?? $row->IdProducto,
                    'Cantidad' => $Cantidad,
                    'PrecioUnitario' => $PrecioUni,
                    'SubTotal' => $SubTotal,
                    'Descuento' => 0,
                    'Total' => $SubTotal,
                    'IdUsuarioCreacion' => $row->IdCajero,
                ]));
            }
            $record->DetallesPago()->saveMany($newDetalles);
        }

        return response()->json(['message' => 'Detalles creados correctamente']);
    }

    public function detallesList()
    {
        $records = CajaComprobantePago::query()
            ->limit(5)
            ->with([
                'detallesView'
            ])
            ->orderBy('FechaCobranza', 'desc')
            ->get();

        dd($records->toArray());
        return response()->json($records);
    }
}
