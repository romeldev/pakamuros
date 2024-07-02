<?php

namespace Modules\Farmacia\Http\Controllers;

use App\SIGH\Models\Facturacion\CatalogoBienInsumo;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Modules\Farmacia\Events\RegenerarEvent;
use Modules\Farmacia\Http\Resources\RegeneracionResource;
use Modules\Farmacia\Jobs\RegenerarSaldoJob;
use Modules\Farmacia\Models\FarmMovimientoDetalle;
use Modules\Farmacia\Models\Regeneracion;
use Modules\Farmacia\Models\Saldo;
use Modules\Farmacia\Models\SaldoDetallado;

class RegenerarController extends Controller
{
    public function index(Request $request)
    {
        $data = Regeneracion::with([
            'Producto',
            'Almacen',
            'Empleado'
        ])
            ->orderBy('id', 'desc')
            ->get();
        return response()->json(RegeneracionResource::collection($data));
    }

    public function store(Request $request)
    {
        $request->validate([
            'IdAlmacenes' => 'required|array|min:1',
            'Codigo' => 'nullable',
        ]);
        $IdAlmacenes = $request->IdAlmacenes;
        $Codigo = $request->Codigo;
        $IdProducto = null;
        $IdEmpleado = auth()->id();
        if (trim($Codigo) != '') {
            $temp = CatalogoBienInsumo::where('Codigo', $Codigo)->first();
            if (!$temp) throw new \Exception("Codigo no valido");
            $IdProducto = $temp->IdProducto;
        }
        foreach ($IdAlmacenes as $key => $IdAlmacen) {
            RegenerarSaldoJob::dispatch($IdAlmacen, $IdProducto, $IdEmpleado)
                ->onQueue('farmacia');
            // $this->regenerarSaldos($IdAlmacen, $IdProducto, $IdEmpleado);
        }

        return response()->json("Ok");
    }

    public function fixNegativos()
    {
        $query = DB::connection('sigh')
            ->table('farmSaldoDetallado')
            ->selectRaw('idAlmacen, idProducto')
            ->groupByRaw("idAlmacen, idProducto")
            ->where('Cantidad', '<', 0);
        $data = $query->get();
        $init = count($data);
        $end = count($query->get());
        $IdEmpleado = auth()->id();
        foreach ($data as $row) {
            RegenerarSaldoJob::dispatch($row->idAlmacen, $row->idProducto, $IdEmpleado)
                ->onQueue('farmacia');
            // $this->regenerarSaldos($row->idAlmacen, $row->idProducto, $IdEmpleado);
        };
        dd($init, $end);
        // dd($data);
    }

    public function regenerarSaldos(int $IdAlmacenTarget, $IdProducto, $IdEmpleado)
    {
        $process = Regeneracion::where('IdAlmacen', $IdAlmacenTarget)->where('Procesando', 1)->first();
        if ($process) throw new \Exception("Almacen se encuentra procesando");

        set_time_limit(0);
        ini_set('memory_limit', '-1');
        ini_set('max_execution_time', 0);

        $registro = Regeneracion::create(['IdAlmacen' => $IdAlmacenTarget, 'IdProducto' => $IdProducto, 'IdEmpleado' => $IdEmpleado]);
        event(new RegenerarEvent($registro, 'C'));

        $idAlmacenes = DB::connection('sigh')
            ->table('farmMovimiento')
            ->where('MovTipo', 'E')
            // ->where('idAlmacenDestino', '<>', 0)
            ->where('idAlmacenDestino', '=', $IdAlmacenTarget)
            ->selectRaw('DISTINCT idAlmacenDestino')
            ->pluck('idAlmacenDestino');
        //fixed 6-155-211

        foreach ($idAlmacenes as $key => $idAlmacen) {
            $query = DB::connection('sigh')
                ->table('farmMovimientoDetalle as FMD')
                ->join('farmMovimiento AS FM', function ($join) {
                    $join->on('FMD.MovNumero', '=', 'FM.movNumero');
                    $join->on('FMD.MovTipo', '=', 'FM.movTipo');
                })
                ->where('FM.idAlmacenDestino', $idAlmacen)
                // ->whereIn('FMD.idProducto', [11727, 20008])
                ->selectRaw('FMD.idProducto, FMD.IdTipoSalidaBienInsumo')
                ->groupByRaw("FMD.idProducto, FMD.IdTipoSalidaBienInsumo");

            isset($IdProducto) && $query->where('FMD.idProducto', $IdProducto);
            $productos = $query->get();

            foreach ($productos as $key => $producto) {
                $producto = (array) $producto;

                //DESTROY SALDO
                Saldo::where('idAlmacen', $idAlmacen)
                    ->where('idProducto', $producto['idProducto'])
                    ->where('IdTipoSalidaBienInsumo', $producto['IdTipoSalidaBienInsumo'])
                    ->lockForUpdate()
                    ->delete();
                SaldoDetallado::where('idAlmacen', $idAlmacen)
                    ->where('idProducto', $producto['idProducto'])
                    ->where('IdTipoSalidaBienInsumo', $producto['IdTipoSalidaBienInsumo'])
                    ->lockForUpdate()
                    ->delete();


                //CREATE SALDO
                $ingresos = FarmMovimientoDetalle::where('idProducto', $producto['idProducto'])
                    ->where('IdTipoSalidaBienInsumo', $producto['IdTipoSalidaBienInsumo'])
                    ->whereHas('movimiento', function ($query) use ($idAlmacen) {
                        $query
                            ->where('idEstadoMovimiento', 1)
                            ->where('idAlmacenDestino', $idAlmacen)
                            ->where('MovTipo', 'E');
                    })
                    ->orderBy('MovNumero', 'asc')
                    ->get();
                //LAST INGRESO
                $last = $ingresos->last();
                if ($last) {
                    $saldoCab = Saldo::create([
                        'idAlmacen' => $idAlmacen,
                        'idProducto' => $producto['idProducto'],
                        'IdTipoSalidaBienInsumo' => $producto['IdTipoSalidaBienInsumo'],
                        'cantidad' => $ingresos->sum('Cantidad'),
                        'Precio' => $last->Precio,
                    ]);
                }

                foreach ($ingresos as $ingreso) {
                    // $saldoCab = Saldo::where('idAlmacen', $idAlmacen)
                    //     ->where('idProducto', $producto['idProducto'])
                    //     ->where('IdTipoSalidaBienInsumo', $producto['IdTipoSalidaBienInsumo'])
                    //     ->lockForUpdate()
                    //     ->first();
                    // if (!$saldoCab) {
                    //     //NO EXISTE
                    //     $saldoCab = Saldo::create([
                    //         'idAlmacen' => $idAlmacen,
                    //         'idProducto' => $producto['idProducto'],
                    //         'IdTipoSalidaBienInsumo' => $producto['IdTipoSalidaBienInsumo'],
                    //         'cantidad' => $ingreso->Cantidad,
                    //         'Precio' => $ingreso->Precio,
                    //     ]);
                    // } else {
                    //     Saldo::where('idAlmacen', $idAlmacen)
                    //         ->where('idProducto', $producto['idProducto'])
                    //         ->where('IdTipoSalidaBienInsumo', $producto['IdTipoSalidaBienInsumo'])
                    //         ->lockForUpdate()
                    //         ->update([
                    //             'cantidad' => $saldoCab->cantidad + $ingreso->Cantidad,
                    //             'Precio' => $ingreso->Precio,
                    //         ]);
                    // }
                    //SALDO DET
                    $saldoDet = SaldoDetallado::where('idAlmacen', $idAlmacen)
                        ->where('idProducto', $producto['idProducto'])
                        ->where('IdTipoSalidaBienInsumo', $producto['IdTipoSalidaBienInsumo'])
                        ->where('Lote', $ingreso->Lote)
                        ->whereDate('FechaVencimiento', $ingreso->FechaVencimiento)
                        ->lockForUpdate()
                        ->first();
                    if (!$saldoDet) {
                        //NO EXISTE
                        $saldoDet = SaldoDetallado::create([
                            'idAlmacen' => $idAlmacen,
                            'idProducto' => $producto['idProducto'],
                            'IdTipoSalidaBienInsumo' => $producto['IdTipoSalidaBienInsumo'],
                            'Lote' => $ingreso->Lote,
                            'FechaVencimiento' => $ingreso->FechaVencimiento->format('d-m-Y'),
                            'Cantidad' => $ingreso->Cantidad,
                            'Precio' => $ingreso->Precio,
                            'RegistroSanitario' => $ingreso->RegistroSanitario,
                        ]);
                    } else {
                        SaldoDetallado::where('idAlmacen', $idAlmacen)
                            ->where('idProducto', $producto['idProducto'])
                            ->where('IdTipoSalidaBienInsumo', $producto['IdTipoSalidaBienInsumo'])
                            ->where('Lote', $ingreso->Lote)
                            ->whereDate('FechaVencimiento', $ingreso->FechaVencimiento)
                            ->lockForUpdate()
                            ->update([
                                'Cantidad' => $saldoDet->Cantidad + $ingreso->Cantidad,
                                'Precio' => $ingreso->Precio,
                            ]);
                    }
                }
                $salidas = FarmMovimientoDetalle::where('idProducto', $producto['idProducto'])
                    ->where('IdTipoSalidaBienInsumo', $producto['IdTipoSalidaBienInsumo'])
                    ->whereHas('movimiento', function ($query) use ($idAlmacen) {
                        $query->where('idEstadoMovimiento', 1)
                            ->where('idAlmacenOrigen', $idAlmacen)
                            ->where('MovTipo', 'S');
                    })
                    ->orderBy('MovNumero', 'asc')
                    ->get();

                //LAST SALIDA
                if ($saldoCab) {
                    Saldo::where('idAlmacen', $idAlmacen)
                        ->where('idProducto', $producto['idProducto'])
                        ->where('IdTipoSalidaBienInsumo', $producto['IdTipoSalidaBienInsumo'])
                        ->lockForUpdate()
                        ->update([
                            'cantidad' => $saldoCab->cantidad + $salidas->sum('Cantidad'),
                        ]);
                }

                foreach ($salidas as $salida) {
                    // $saldoCab = Saldo::where('idAlmacen', $idAlmacen)
                    //     ->where('idProducto', $producto['idProducto'])
                    //     ->where('IdTipoSalidaBienInsumo', $producto['IdTipoSalidaBienInsumo'])
                    //     ->lockForUpdate()
                    //     ->first();
                    // if (!$saldoCab) {
                    //     //NO EXISTE
                    //     $saldoCab = Saldo::create([
                    //         'idAlmacen' => $idAlmacen,
                    //         'idProducto' => $producto['idProducto'],
                    //         'IdTipoSalidaBienInsumo' => $producto['IdTipoSalidaBienInsumo'],
                    //         'cantidad' => 0 - $salida->Cantidad,
                    //         'Precio' => $salida->Precio,
                    //     ]);
                    // } else {
                    //     Saldo::where('idAlmacen', $idAlmacen)
                    //         ->where('idProducto', $producto['idProducto'])
                    //         ->where('IdTipoSalidaBienInsumo', $producto['IdTipoSalidaBienInsumo'])
                    //         ->lockForUpdate()
                    //         ->update([
                    //             'cantidad' => $saldoCab->cantidad - $salida->Cantidad,
                    //             'Precio' => $salida->Precio,
                    //         ]);
                    // }
                    //SALDO DET
                    $saldoDet = SaldoDetallado::where('idAlmacen', $idAlmacen)
                        ->where('idProducto', $producto['idProducto'])
                        ->where('IdTipoSalidaBienInsumo', $producto['IdTipoSalidaBienInsumo'])
                        ->where('Lote', $salida->Lote)
                        ->whereDate('FechaVencimiento', $salida->FechaVencimiento)
                        ->lockForUpdate()
                        ->first();
                    if (!$saldoDet) {
                        //NO EXISTE
                        $saldoDet = SaldoDetallado::create([
                            'idAlmacen' => $idAlmacen,
                            'idProducto' => $producto['idProducto'],
                            'IdTipoSalidaBienInsumo' => $producto['IdTipoSalidaBienInsumo'],
                            'Lote' => $salida->Lote,
                            'FechaVencimiento' => $salida->FechaVencimiento->format('d-m-Y'),
                            'Cantidad' => 0 - $salida->Cantidad,
                            'Precio' => $salida->Precio,
                            'RegistroSanitario' => $salida->RegistroSanitario,
                        ]);
                    } else {
                        SaldoDetallado::where('idAlmacen', $idAlmacen)
                            ->where('idProducto', $producto['idProducto'])
                            ->where('IdTipoSalidaBienInsumo', $producto['IdTipoSalidaBienInsumo'])
                            ->where('Lote', $salida->Lote)
                            ->whereDate('FechaVencimiento', $salida->FechaVencimiento)
                            ->lockForUpdate()
                            ->update([
                                'Cantidad' => $saldoDet->Cantidad - $salida->Cantidad,
                                'Precio' => $salida->Precio,
                            ]);
                    }
                }
                // dd($ingresos->sum('Cantidad'), $salidas->sum('Cantidad'));
            }

            $registro->Procesando = false;
            $registro->save();
            event(new RegenerarEvent($registro, 'A'));
            return $registro;
        }
    }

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
            $res = $item->detallado->each(function ($det) use ($item) {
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
