<?php

namespace Modules\Farmacia\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Modules\Farmacia\Models\FarmMovimientoDetalle;
use Modules\Farmacia\Models\Saldo;
use Modules\Farmacia\Models\SaldoDetallado;

class ToolsController extends Controller
{

    public function fixSaldos()
    {
        $saldos = Saldo::whereHas('detallado', function ($query) {
            $query->where('Cantidad', '<', 0);
            // ->havingRaw("SUM(Cantidad) = 0");
        })
            ->with(['detallado' => function ($query) {
                $query->where('Cantidad', '<>', 0);
            }])
            ->where('cantidad', 0)
            // ->where('idProducto', 11727)
            ->get();
        $filters = $saldos->filter(function ($item) {
            return $item->detallado->sum('Cantidad') == 0;
        });
        $filters->each(function ($item) {
            $res = $item->detallado->each(function ($det) use ($item){
                // dd($item->idAlmacen, $det->idProducto, $det->IdTipoSalidaBienInsumo, $det->Lote);
                SaldoDetallado::where('idAlmacen', $item->idAlmacen)
                ->where('idProducto', $det->idProducto)
                ->where('IdTipoSalidaBienInsumo', $det->IdTipoSalidaBienInsumo)
                ->where('Lote', $det->Lote)
                // ->whereDate('FechaVencimiento', $salida->FechaVencimiento)
                // ->lockForUpdate()
                ->update([
                    'Cantidad' => 0,
                ]);
            });
            // dd('res',$res);
        });
        dd($filters->toArray());
    }
}
