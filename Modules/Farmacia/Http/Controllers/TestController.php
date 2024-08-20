<?php

namespace Modules\Farmacia\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Farmacia\Models\FarmMovimientoDetalle;
use Modules\Farmacia\Models\Saldo;
use Modules\Farmacia\Models\SaldoDetallado;

class TestController extends Controller
{

    public function fix()
    {
        $records = FarmMovimientoDetalle::where('MovTipo', 'S')
            // ->whereHas('movimiento', function ($q) {
            //     $q->where('idTipoConcepto', 21);
            // })
            ->whereHas('devoluciones', function ($q) {
                $q->whereRaw("farmMovimientoDetalle.Cantidad = FacturacionBienesDevoluciones.CantidadAdevolver")
                    ->whereNull('IdTipoSalidaBienInsumo');
            })
            ->get();
            // dd($records->count());
        foreach ($records as $key => $row) {
            $row->load(['devoluciones' => function ($q) use ($row) {
                $q->where("CantidadAdevolver", $row->Cantidad)
                    ->whereNull('IdTipoSalidaBienInsumo');
            }]);
            if ($row->devoluciones->count() > 1) continue;
            $first = $row->devoluciones->first();
            if (empty($first)) continue;
            $first->IdTipoSalidaBienInsumo = $row->IdTipoSalidaBienInsumo;
            $first->Lote = $row->Lote;
            $first->FechaVencimiento = $row->FechaVencimiento;
            $first->RegistroSanitario = $row->RegistroSanitario;
            $first->LockWeb = 1;
            $first->save();
            // DD($first->toArray(), $records->count());
        }
        dd($records);
    }
}
