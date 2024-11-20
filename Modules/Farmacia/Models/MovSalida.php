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
    public function storeMSDetalles($detalles, int $param220)
    {

        $currentDate = Carbon::now()->format('d-m-Y H:i:s');
        $itemNumber = 1;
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
            if ($stockTotal < $detalle['Cantidad']) {
                $almacenDesc = $this->origen->descripcion;
                throw ValidationException::withMessages([
                    "Detalles.$key.Cantidad" => "Stock insuficiente del Producto({$detalle['Codigo']}) en el Almacen: '{$almacenDesc}'"
                ]);
            }
            foreach ($saldos as $saldo) {
                $fechaVenc = $saldo->FechaVencimiento->format('d-m-Y H:i:s');
                $farmMovDet = new FarmMovimientoDetalle();
                $farmMovDet->MovNumero      = $this->MovNumero;
                $farmMovDet->MovTipo        = 'S';
                $farmMovDet->idProducto     = $detalle['IdProducto'];
                $farmMovDet->Precio           = $detalle['Precio'];
                $farmMovDet->Lote             = $saldo->Lote;
                $farmMovDet->FechaVencimiento = $fechaVenc;
                $farmMovDet->IdTipoSalidaBienInsumo = $saldo->IdTipoSalidaBienInsumo;
                // $farmMovDet->RegistroSanitario = $detalle['RegistroSanitario'];
                $farmMovDet->RegistroSanitario = $saldo->RegistroSanitario;
                $farmMovDet->Item            = $itemNumber;
                $itemNumber++;
                if ($saldo->Cantidad >= $detalle['Cantidad']) {
                    //FarmActualizaSaldosPorProducto
                    $saldo->Cantidad -= $detalle['Cantidad'];
                    Saldo::actualizaSaldosPorProducto(
                        'S',
                        $saldo->idAlmacen,
                        $saldo->idProducto,
                        $saldo->Lote,
                        $fechaVenc,
                        $detalle['Cantidad'],
                        $detalle['Precio'],
                        $saldo->IdTipoSalidaBienInsumo,
                        $saldo->RegistroSanitario
                    );
                    Saldo::actualizaSaldosMensual(
                        'S',
                        $saldo->idAlmacen,
                        $saldo->idProducto,
                        $detalle['Cantidad'],
                        $currentDate,
                        $saldo->Lote,
                        $fechaVenc,
                        $detalle['Precio'],
                        $saldo->IdTipoSalidaBienInsumo
                    );

                    $farmMovDet->Cantidad         = (int)$detalle['Cantidad'];
                    $farmMovDet->Total            = (int)$detalle['Cantidad'] * $detalle['Precio'];
                    $farmMovDet->save();
                    break;
                } else {
                    //FarmActualizaSaldosPorProducto
                    $cantidadActual = $saldo->Cantidad;
                    $detalle['Cantidad'] -= $cantidadActual;
                    $saldo->Cantidad = 0;

                    Saldo::actualizaSaldosPorProducto(
                        'S',
                        $saldo->idAlmacen,
                        $saldo->idProducto,
                        $saldo->Lote,
                        $fechaVenc,
                        $cantidadActual,
                        $detalle['Precio'],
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
                        $detalle['Precio'],
                        $saldo->IdTipoSalidaBienInsumo
                    );

                    //$saldo->save();

                    $farmMovDet->Cantidad         = (int)$cantidadActual;
                    $farmMovDet->Total            = $cantidadActual * $detalle['Precio'];
                    $farmMovDet->save();
                }
            }
        }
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
