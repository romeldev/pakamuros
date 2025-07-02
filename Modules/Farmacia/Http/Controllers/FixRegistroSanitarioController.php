<?php

namespace Modules\Farmacia\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Farmacia\Models\FarmMovimientoDetalle;
use Modules\Farmacia\Models\IciDiarioLote;
use PhpOffice\PhpSpreadsheet\Calculation\TextData\Replace;

class FixRegistroSanitarioController extends Controller
{
    public function fix(Request $request)
    {
        $records = IciDiarioLote::query()
            // ->where('SaldoPrevio', '<', 0)
            // ->orWhere('StockFin', '<', 0)
            ->where('StockFin', '<', 0)
            // ->where('CodigoMed', '02724')
            ->where('IdAlmacen', 8)
            ->orderBy('id', 'desc')
            ->get();

        $control = [];
        $total = $records->count();
        $witoutOut = 0;

        foreach ($records as $raw) {
            $query = FarmMovimientoDetalle::query()
                ->where('idProducto', $raw->IdProducto)
                // ->where('RegistroSanitario', $raw->RegistroSanitario)
                ->where('Lote', $raw->Lote)
                ->whereDate('FechaVencimiento', $raw->FecExp->format('Y-m-d'))
                ->whereHas('Movimiento', function ($query) use ($raw) {
                    $idAlmacen = $raw->IdAlmacen;
                    $query->whereDate('fechaCreacion', '<=', $raw->FechaReporte)
                        ->where('idEstadoMovimiento', 1)
                        ->where(function ($query) use ($idAlmacen) {
                            $query->where(function ($query) use ($idAlmacen) {
                                $query->where('MovTipo', 'S')->where('IdAlmacenOrigen', $idAlmacen);
                            })->orWhere(function ($query) use ($idAlmacen) {
                                $query->where('MovTipo', 'E')->where('IdAlmacenDestino', $idAlmacen);
                            });
                        });
                });

            $movs = $query->get();

            $movs = $movs->sortBy(function ($item) {
                $item->Movimiento->load('TipoConcepto');
                return $item->Movimiento->fechaCreacion;
            });
            // dd($movs->toArray());

            $inputs = $movs->where('MovTipo', 'E');
            $outputs = $movs->where('MovTipo', 'S');

            // Salidas sin entrada
            if (
                $inputs->where('RegistroSanitario', $raw->RegistroSanitario)->count() == 0
                && $outputs->where('RegistroSanitario', $raw->RegistroSanitario)->count() > 0
            ) {
                $last = $inputs->filter(function ($item) use ($raw) {
                    return $item->Movimiento->idTipoConcepto != 21;
                })->last();
                dd('Salidas sin entrada', $last);
                if (!$last) continue;
                $query->where('MovTipo', 'S')
                    ->where('RegistroSanitario', $raw->RegistroSanitario)
                    ->update(['RegistroSanitario' => str_replace('-', '', $last->RegistroSanitario)]);

                // return vsprintf(str_replace('?', '%s', $query->toSql()), collect($query->getBindings())->map(function ($binding) {
                //     return is_numeric($binding) ? $binding : "'{$binding}'";
                // })->toArray());
                $witoutOut++;
                continue;
            }

            //Tiene ingreso de inventario
            $filters = $inputs->filter(function ($item) use ($raw) {
                return $item->Movimiento->idTipoConcepto == 19; //INVENTARIO
                // && $item->RegistroSanitario != $raw->RegistroSanitario;
            });
            $target = $filters->first();
            if ($filters->count() > 0 && $target->RegistroSanitario != $raw->RegistroSanitario) {
                // dd($raw->RegistroSanitario, 'Tiene ingreso de inventario', $target->RegistroSanitario, $filters->toArray());
                $query->where('RegistroSanitario', $raw->RegistroSanitario)
                    ->update(['RegistroSanitario' => $target->RegistroSanitario]);
                $witoutOut++;
                continue;
            }

            //tiene registros con S/R TENIENDO REGISTRO SANITARIO
            // $sr_movs = $query->where('RegistroSanitario', 'S/R')->get();
            // $ing = $inputs->where('RegistroSanitario', $raw->RegistroSanitario)->sum('Cantidad');
            // $sal = $outputs->where('RegistroSanitario', $raw->RegistroSanitario)->sum('Cantidad');
            // if ($sr_movs->count() > 0 && ($ing - $sal) < 0) {
            //     // dd($raw->RegistroSanitario, 'Tiene registros con S/R teniendo registro sanitario', $sr_movs->toArray());
            //     $query->where('RegistroSanitario', 'S/R')
            //         ->update(['RegistroSanitario' => $raw->RegistroSanitario]);
            //     $witoutOut++;
            //     continue;
            // }
        }
        dd($witoutOut, $total);

        return response()->json("Ok");
    }
}
