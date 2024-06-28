<?php

namespace Modules\Farmacia\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\DB;
use Modules\Farmacia\Models\FarmMovimientoDetalle;
use Modules\Farmacia\Models\Regeneracion;
use Modules\Farmacia\Models\Saldo;
use Modules\Farmacia\Models\SaldoDetallado;

class RegenerarSaldoJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private int $IdAlmacen;
    private $IdProducto;
    public $tries = 1;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(int $IdAlmacen, $IdProducto)
    {
        $this->IdAlmacen = $IdAlmacen;
        $this->IdProducto = $IdProducto;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $IdAlmacen = $this->IdAlmacen;
        $IdProducto = $this->IdProducto;
        $process = Regeneracion::where('IdAlmacen', $IdAlmacen)->where('Procesando', 1)->first();
        if ($process) throw new \Exception("Almacen se encuentra procesando");

        set_time_limit(0);
        ini_set('memory_limit', '-1');
        ini_set('max_execution_time', 0);

        $registro = Regeneracion::create(['IdAlmacen' => $IdAlmacen, 'IdProducto' => $IdProducto, 'IdEmpleado' => auth()->id()]);

        $idAlmacenes = DB::connection('sigh')
            ->table('farmMovimiento')
            ->where('MovTipo', 'E')
            ->where('idAlmacenDestino', '=', $IdAlmacen)
            ->selectRaw('DISTINCT idAlmacenDestino')
            ->pluck('idAlmacenDestino');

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

                foreach ($ingresos as $ingreso) {
                    $saldoCab = Saldo::where('idAlmacen', $idAlmacen)
                        ->where('idProducto', $producto['idProducto'])
                        ->where('IdTipoSalidaBienInsumo', $producto['IdTipoSalidaBienInsumo'])
                        ->lockForUpdate()
                        ->first();
                    if (!$saldoCab) {
                        //NO EXISTE
                        $saldoCab = Saldo::create([
                            'idAlmacen' => $idAlmacen,
                            'idProducto' => $producto['idProducto'],
                            'IdTipoSalidaBienInsumo' => $producto['IdTipoSalidaBienInsumo'],
                            'cantidad' => $ingreso->Cantidad,
                            'Precio' => $ingreso->Precio,
                        ]);
                    } else {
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
                        // ->whereDate('FechaVencimiento', $ingreso->FechaVencimiento)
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
                            // ->whereDate('FechaVencimiento', $ingreso->FechaVencimiento)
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
                        $saldoCab = Saldo::create([
                            'idAlmacen' => $idAlmacen,
                            'idProducto' => $producto['idProducto'],
                            'IdTipoSalidaBienInsumo' => $producto['IdTipoSalidaBienInsumo'],
                            'cantidad' => 0 - $salida->Cantidad,
                            'Precio' => $salida->Precio,
                        ]);
                    } else {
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
                        // ->whereDate('FechaVencimiento', $salida->FechaVencimiento)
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
                            // ->whereDate('FechaVencimiento', $salida->FechaVencimiento)
                            ->lockForUpdate()
                            ->update([
                                'Cantidad' => $saldoDet->Cantidad - $salida->Cantidad,
                                'Precio' => $salida->Precio,
                            ]);
                    }
                }
            }

            $registro->Procesando = false;
            $registro->save();
            return $registro;
        }
    }
}
