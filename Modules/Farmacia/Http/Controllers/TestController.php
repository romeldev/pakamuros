<?php

namespace Modules\Farmacia\Http\Controllers;

use Illuminate\Routing\Controller;
use Modules\Farmacia\Models\FarmMovimientoDetalle;
use Illuminate\Support\Facades\Http;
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

    public function test()
    {
        $headers = [
            'User-Agent' => getUserAgent(),
        ];
        $registros = SaldoDetallado::select('RegistroSanitario')
            ->whereNotNull('RegistroSanitario')
            ->whereNotIn('RegistroSanitario', [
                "SINREWG",
                "SINREG",
                "SIN REG",
                "S/R",
                "RSAL4551110E",
                "PMQ8153",
                "NS0CS747923PE",
                "MINSAE0018",
                "MINSAE0017",
                "L1001822ENAABLB",
                "ISPEE0078",
                "ISPEE0070",
                "ISPEE0030",
            ])
            ->groupBy('RegistroSanitario')
            ->orderByDesc('RegistroSanitario')
            ->pluck('RegistroSanitario');

        $body = array_values($registros->toArray());
        $url = "http://127.0.0.1:8080/api/scraper/digemid/products";

        $res = Http::withHeaders($headers)->post($url, $body);

        dd($res->json(), $res->status(), $url, $body);

        return response()->json([
            'status' => 'ok',
            'message' => 'Registros actualizados correctamente',
        ]);
    }
}
