<?php

namespace Modules\Farmacia\Models;

use Carbon\Carbon;
use \Illuminate\Validation\ValidationException;

class MovSalida extends FarmMovimiento
{

    protected $attributes = [
        'MovTipo' => 'S',
    ];

    protected static function booted()
    {
        static::addGlobalScope('MovSalida', function ($query) {
            $query->where('MovTipo', 'S');
        });
    }

    public function notaIngreso()
    {
        return $this->hasOne(NotaIngreso::class, 'MovNumero', 'MovOrigenNumero');
    }

    /**
     * USE IN: VentaFarm, NotaSalidaFarm
     */
    public function storeMSDetalles($detalles, int $param220, bool $usarPrecioLote = false)
    {

        $currentDate = Carbon::now()->format('d-m-Y H:i:s');
        $itemNumber = 1;
        $msDetalles = collect([]);
        foreach ($detalles as $key => $detalle) {
            //farmMovimientoDetalleAgregar
            $saldos = $detalle['DBSaldos'];
            if ($this->tipoConcepto->codigoMINSA != '05') {
                $fechaMinDespacho = Carbon::now()->addDays($param220);
                if (isset($detalle['FechaVencimiento']) && $detalle['FechaVencimiento'] < $fechaMinDespacho->format('Y-m-d')) {
                    throw ValidationException::withMessages([
                        "Detalles.$key.FechaVencimiento" => "La Fecha de Vencimiento del Producto({$detalle['Codigo']}) debe ser mayor o igual a {$fechaMinDespacho->format('d-m-Y')}"
                    ]);
                }
                $saldos = $saldos->where('FechaVencimiento', '>=', $fechaMinDespacho->format('Y-m-d'))
                    ->where("Cantidad", ">", 0);
            }
            $stockTotal = $saldos->sum('Cantidad');
            $CantPendiente = (int)$detalle['Cantidad'];
            if ($stockTotal < $CantPendiente) {
                $almacenDesc = $this->origen->descripcion;
                throw ValidationException::withMessages([
                    "Detalles.$key.Cantidad" => "Stock insuficiente del Producto({$detalle['Codigo']}) en el Almacen: '{$almacenDesc}'"
                ]);
            }
            foreach ($saldos as $saldo) {
                $fechaVenc = $saldo->FechaVencimiento->format('d-m-Y H:i:s');
                $farmMovDet = new FarmMovimientoDetalle();
                $precio = $usarPrecioLote ? $saldo->Precio : $detalle['Precio'];
                $farmMovDet->MovNumero              = $this->MovNumero;
                $farmMovDet->MovTipo                = 'S';
                $farmMovDet->idProducto             = $detalle['IdProducto'];
                $farmMovDet->Precio                 = $precio;
                $farmMovDet->PrecioSaldo            = $saldo->Precio;
                $farmMovDet->PrecioIngresado        = $detalle['Precio'];
                $farmMovDet->Lote                   = $saldo->Lote;
                $farmMovDet->FechaVencimiento       = $fechaVenc;
                $farmMovDet->IdTipoSalidaBienInsumo = $saldo->IdTipoSalidaBienInsumo;
                $farmMovDet->RegistroSanitario      = $saldo->RegistroSanitario;
                $farmMovDet->Item                   = $itemNumber;
                $itemNumber++;
                if ($saldo->Cantidad >= $CantPendiente) {
                    //FarmActualizaSaldosPorProducto
                    $saldo->Cantidad -= $CantPendiente;
                    Saldo::actualizaSaldosPorProducto(
                        'S',
                        $saldo->idAlmacen,
                        $saldo->idProducto,
                        $saldo->Lote,
                        $fechaVenc,
                        $CantPendiente,
                        $saldo->Precio,
                        $saldo->IdTipoSalidaBienInsumo,
                        $saldo->RegistroSanitario
                    );
                    Saldo::actualizaSaldosMensual(
                        'S',
                        $saldo->idAlmacen,
                        $saldo->idProducto,
                        $CantPendiente,
                        $currentDate,
                        $saldo->Lote,
                        $fechaVenc,
                        $saldo->Precio,
                        $saldo->IdTipoSalidaBienInsumo
                    );

                    $farmMovDet->Cantidad         = $CantPendiente;
                    $farmMovDet->Total            = $CantPendiente * $farmMovDet->Precio;
                    $farmMovDet->save();
                    $msDetalles->push($farmMovDet);
                    break;
                } else {
                    //FarmActualizaSaldosPorProducto
                    $cantidadActual = $saldo->Cantidad;
                    $CantPendiente -= $cantidadActual;
                    $saldo->Cantidad = 0;

                    Saldo::actualizaSaldosPorProducto(
                        'S',
                        $saldo->idAlmacen,
                        $saldo->idProducto,
                        $saldo->Lote,
                        $fechaVenc,
                        $cantidadActual,
                        $saldo->Precio,
                        $saldo->IdTipoSalidaBienInsumo,
                        $saldo->RegistroSanitario
                    );
                    Saldo::actualizaSaldosMensual(
                        'S',
                        $saldo->idAlmacen,
                        $saldo->idProducto,
                        $cantidadActual,
                        $currentDate,
                        $saldo->Lote,
                        $fechaVenc,
                        $saldo->Precio,
                        $saldo->IdTipoSalidaBienInsumo
                    );

                    //$saldo->save();

                    $farmMovDet->Cantidad         = $cantidadActual;
                    $farmMovDet->Total            = $cantidadActual * $farmMovDet->Precio;
                    $farmMovDet->save();
                    $msDetalles->push($farmMovDet);
                }
            }
        }

        return $msDetalles;
    }

    public function anularMSDetalles($detalles)
    {
        $current = Carbon::now()->format('d-m-Y H:i:s');
        foreach ($detalles as $detalle) {
            $fechaVenc = Carbon::parse($detalle['FechaVencimiento'])->format('d-m-Y H:i:s');
            Saldo::actualizaSaldosPorProducto(
                'E',
                $this->idAlmacenOrigen,
                $detalle['IdProducto'],
                $detalle['Lote'],
                $fechaVenc,
                $detalle['Cantidad'],
                $detalle['Precio'],
                $detalle['IdTipoSalidaBienInsumo'],
                $detalle['RegistroSanitario']
            );
            Saldo::actualizaSaldosMensual(
                'E',
                $this->idAlmacenOrigen,
                $detalle['IdProducto'],
                $detalle['Cantidad'],
                $current,
                $detalle['Lote'],
                $fechaVenc,
                $detalle['Precio'],
                $detalle['IdTipoSalidaBienInsumo']
            );
        }
    }

    public function anularVentaDetalles()
    {
        $detalles = $this->detalles;
        $current = Carbon::now()->format('d-m-Y H:i:s');
        foreach ($detalles as $detalle) {
            $fechaVenc = $detalle->FechaVencimiento->format('d-m-Y H:i:s');
            Saldo::actualizaSaldosPorProducto(
                'E',
                $this->idAlmacenOrigen,
                $detalle->idProducto,
                $detalle->Lote,
                $fechaVenc,
                $detalle->Cantidad,
                $detalle->Precio,
                $detalle->IdTipoSalidaBienInsumo,
                $detalle->RegistroSanitario
            );
            Saldo::actualizaSaldosMensual(
                'E',
                $this->idAlmacenOrigen,
                $detalle->idProducto,
                $detalle->Cantidad,
                $current,
                $detalle->Lote,
                $fechaVenc,
                $detalle->Precio,
                $detalle->IdTipoSalidaBienInsumo
            );
        }
    }
}
