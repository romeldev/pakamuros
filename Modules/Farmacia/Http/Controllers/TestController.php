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
        set_time_limit(0);
        ini_set('memory_limit', '-1');
        ini_set('max_execution_time', 0);
        $headers = [
            'User-Agent' => getUserAgent(),
        ];
        $reg_consultados = cache()->get('reg_consultados') ?? [];
        $registros = SaldoDetallado::select('RegistroSanitario')
            ->whereNotNull('RegistroSanitario')
            ->whereNotIn('RegistroSanitario', [
                "SINREWG",
                "SINREG",
                "SIN REG",
                "S/R",
            ])
            // ->where('RegistroSanitario', 'like', 'DM%')
            ->groupBy('RegistroSanitario')
            ->orderByDesc('RegistroSanitario')
            ->pluck('RegistroSanitario');

        $body = array_values($registros->toArray());
        // $url = "http://172.16.100.65/api/scraper/digemid/products";
        $url = "http://172.16.100.65/api/scraper/digemid/devices";
        foreach ($registros as $key => $row) {
            //check if the row is already in reg_consultados
            if (in_array($row, $reg_consultados)) continue;
            $res = Http::withHeaders($headers)->get("$url/$row", $body);
            if ($res->status() !== 200) {
                $json = $res->json();
                if (
                    isset($json['message']) && ($json['message'] === 'No se encontraron resultados')
                    || $json['message'] = 'Sin Resultados: No se encontraron resultados para su búsqueda, pruebe con otros valores.'
                ) {
                    $reg_consultados[] = $row;
                    continue;
                } else {
                    dd($json);
                    break;
                }
            };
            $reg_consultados[] = $row;
        }

        cache()->rememberForever('reg_consultados', function () use ($reg_consultados) {
            return $reg_consultados;
        });


        return response()->json([
            'status' => 'ok',
            'message' => 'Registros actualizados correctamente',
        ]);
    }
}
