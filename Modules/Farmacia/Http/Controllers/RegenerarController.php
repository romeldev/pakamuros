<?php

namespace Modules\Farmacia\Http\Controllers;

use App\SIGH\Models\Facturacion\CatalogoBienInsumo;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Modules\Farmacia\Events\RegenerarEvent;
use Modules\Farmacia\Http\Resources\RegeneracionListResource;
use Modules\Farmacia\Http\Resources\RegeneracionResource;
use Modules\Farmacia\Jobs\RegenerarSaldoJob;
use Modules\Farmacia\Models\FarmMovimientoDetalle;
use Modules\Farmacia\Models\Regeneracion;
use Modules\Farmacia\Models\RegeneracionDetalle;
use Modules\Farmacia\Models\Saldo;
use Modules\Farmacia\Models\SaldoDetallado;

class RegenerarController extends Controller
{
    public function index(Request $request)
    {
        $query = Regeneracion::with([
            'Producto',
            'Almacen',
            'Empleado',
        ])
            ->withCount(['Procesados', 'Detalles'])
            ->orderBy('id', 'desc');
        isset($request->IdAlmacenes) && count($request->IdAlmacenes) > 0 && $query->whereIn('IdAlmacen', $request->IdAlmacenes);
        $data = $query->get();
        return response()->json(RegeneracionListResource::collection($data));
    }

    public function show(Regeneracion $regenerar)
    {
        $regenerar->load(['Detalles.Producto', 'Detalles.Empleado']);
        return response()->json(RegeneracionResource::make($regenerar));
    }

    public function update(Regeneracion $regenerar)
    {
        $registro = $this->regenerarSaldos($regenerar->IdAlmacen, null, auth()->id(), true);
        $registro->load(['Detalles.Producto', 'Detalles.Empleado']);
        return response()->json(RegeneracionResource::make($registro));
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
            // RegenerarSaldoJob::dispatch($IdAlmacen, $IdProducto, $IdEmpleado)
            //     ->onQueue('default');
            $this->regenerarSaldos($IdAlmacen, $IdProducto, $IdEmpleado);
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
            // RegenerarSaldoJob::dispatch($row->idAlmacen, $row->idProducto, $IdEmpleado)
            //     ->onQueue('default');
            $this->regenerarSaldos($row->idAlmacen, $row->idProducto, $IdEmpleado);
        };
        dd($init, $end);
        // dd($data);
    }

    public function regenerarSaldos(int $IdAlmacenTarget, $IdProducto, $IdEmpleado, $Continuar = false)
    {
        set_time_limit(0);
        ini_set('memory_limit', '-1');
        ini_set('max_execution_time', 0);

        $process = Regeneracion::where('IdAlmacen', $IdAlmacenTarget)
            ->withCount(['Pendientes', 'Procesados', 'Detalles'])
            ->Procesando()
            ->first();
        if ($process && !$Continuar) throw new \Exception("Almacen se encuentra procesando");
        if ($process && $Continuar) {
            $registro = $process;
            if ($registro->pendientes->count() == 0) throw new \Exception("Almacen no tiene pendientes");
            event(new RegenerarEvent($registro, 'A', $registro->detalles->count(), $registro->procesados->count()));
        } else {
            $registro = Regeneracion::create(['IdAlmacen' => $IdAlmacenTarget, 'IdEmpleado' => $IdEmpleado]);
            event(new RegenerarEvent($registro, 'C'));
        }
        $Pendiente = $registro->pendientes->count() > 0;

        $idAlmacenes = DB::connection('sigh')
            ->table('farmMovimiento')
            ->where('MovTipo', 'E')
            ->where('idAlmacenDestino', '=', $IdAlmacenTarget)
            ->selectRaw('DISTINCT idAlmacenDestino')
            ->pluck('idAlmacenDestino');

        foreach ($idAlmacenes as $key => $idAlmacen) {
            $query = DB::connection('sigh')
                ->table('farmMovimientoDetalle as FMD')
                ->join('farmMovimiento AS FM', function ($join) {
                    $join->on('FMD.MovNumero', '=', 'FM.movNumero');
                    $join->on('FMD.MovTipo', '=', 'FM.movTipo');
                })
                ->join('FactCatalogoBienesInsumos as cat', 'FMD.idProducto', '=', 'cat.idProducto')
                ->where('FM.idAlmacenDestino', $idAlmacen)
                ->selectRaw('FMD.idProducto, FMD.IdTipoSalidaBienInsumo, cat.Codigo, cat.Nombre')
                ->groupByRaw("FMD.idProducto, FMD.IdTipoSalidaBienInsumo, cat.Codigo, cat.Nombre");

            isset($IdProducto) && $query->where('FMD.idProducto', $IdProducto);
            $productos = collect();
            if ($Pendiente) {
                $IdsProductos = $registro->pendientes->pluck('IdProducto');
                $parts = $IdsProductos->chunk(1500);
                foreach ($parts as $part) {
                    $queryClone = clone $query;
                    $queryClone->whereIn('FMD.idProducto', $part);
                    $productos = $productos->merge($queryClone->get());
                }
            } else {
                $productos = $query->get();
            }

            $total = count($productos);
            $nroItem = 1;
            if ($Pendiente) {
                $total = $registro->detalles->count();
                $nroItem = $registro->procesados->count();
            }

            if (!$Pendiente) {
                $details = collect($productos)->map(function ($item) use ($IdEmpleado) {
                    return new RegeneracionDetalle([
                        'IdEmpleado' => $IdEmpleado,
                        'IdProducto' => $item->idProducto,
                        'IdTipoSalidaBienInsumo' => $item->IdTipoSalidaBienInsumo,
                    ]);
                });
                $details = $registro->detalles()->saveMany($details);
            } else {
                $details = $registro->detalles;
            }

            foreach ($productos as $producto) {
                $nroItem++;
                $saldoFinal = null;
                $producto = (array) $producto;
                //DESTROY SALDO
                Saldo::where('idAlmacen', $idAlmacen)
                    ->where('idProducto', $producto['idProducto'])
                    ->where('IdTipoSalidaBienInsumo', $producto['IdTipoSalidaBienInsumo'])
                    ->delete();
                SaldoDetallado::where('idAlmacen', $idAlmacen)
                    ->where('idProducto', $producto['idProducto'])
                    ->where('IdTipoSalidaBienInsumo', $producto['IdTipoSalidaBienInsumo'])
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

                foreach ($ingresos as $ingreso) {
                    $saldoCab = Saldo::where('idAlmacen', $idAlmacen)
                        ->where('idProducto', $producto['idProducto'])
                        ->where('IdTipoSalidaBienInsumo', $producto['IdTipoSalidaBienInsumo'])
                        ->lockForUpdate()
                        ->first();
                    if (!$saldoCab) {
                        //NO EXISTE
                        $saldoFinal = $ingreso->Cantidad;
                        $saldoCab = Saldo::create([
                            'idAlmacen' => $idAlmacen,
                            'idProducto' => $producto['idProducto'],
                            'IdTipoSalidaBienInsumo' => $producto['IdTipoSalidaBienInsumo'],
                            'cantidad' => $ingreso->Cantidad,
                            'Precio' => $ingreso->Precio,
                        ]);
                    } else {
                        $saldoFinal = $saldoCab->cantidad + $ingreso->Cantidad;
                        Saldo::where('idAlmacen', $idAlmacen)
                            ->where('idProducto', $producto['idProducto'])
                            ->where('IdTipoSalidaBienInsumo', $producto['IdTipoSalidaBienInsumo'])
                            ->lockForUpdate()
                            ->update([
                                'cantidad' => $saldoCab->cantidad + $ingreso->Cantidad,
                                'Precio' => $ingreso->Precio,
                            ]);
                    }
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

                foreach ($salidas as $salida) {
                    $saldoCab = Saldo::where('idAlmacen', $idAlmacen)
                        ->where('idProducto', $producto['idProducto'])
                        ->where('IdTipoSalidaBienInsumo', $producto['IdTipoSalidaBienInsumo'])
                        ->lockForUpdate()
                        ->first();
                    if (!$saldoCab) {
                        //NO EXISTE
                        $saldoFinal = 0 - $salida->Cantidad;
                        $saldoCab = Saldo::create([
                            'idAlmacen' => $idAlmacen,
                            'idProducto' => $producto['idProducto'],
                            'IdTipoSalidaBienInsumo' => $producto['IdTipoSalidaBienInsumo'],
                            'cantidad' => 0 - $salida->Cantidad,
                            'Precio' => $salida->Precio,
                        ]);
                    } else {
                        $saldoFinal = $saldoCab->cantidad - $salida->Cantidad;
                        Saldo::where('idAlmacen', $idAlmacen)
                            ->where('idProducto', $producto['idProducto'])
                            ->where('IdTipoSalidaBienInsumo', $producto['IdTipoSalidaBienInsumo'])
                            ->lockForUpdate()
                            ->update([
                                'cantidad' => $saldoCab->cantidad - $salida->Cantidad,
                                'Precio' => $salida->Precio,
                            ]);
                    }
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
                $detail = $details->where('IdProducto', $producto['idProducto'])
                    ->where('IdTipoSalidaBienInsumo', $producto['IdTipoSalidaBienInsumo'])
                    ->first();
                $detail->Saldo = $saldoFinal;
                $detail->Procesando = false;
                $detail->IdEmpleado = $IdEmpleado;
                $detail->save();
                event(new RegenerarEvent($registro, 'A', $total, $nroItem, $producto['Nombre']));
            }
        }
        event(new RegenerarEvent($registro, 'F', 100, 100));
        return $registro;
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
