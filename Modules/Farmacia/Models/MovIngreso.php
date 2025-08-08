<?php

namespace Modules\Farmacia\Models;

use App\SIGH\Models\Common\Parametro;
use Carbon\Carbon;
use \Illuminate\Validation\ValidationException;

class MovIngreso extends FarmMovimiento
{
    // protected $primaryKey   = "MovNumero";
    protected $attributes = [
        'MovTipo' => 'E',
    ];

    protected static function booted()
    {
        static::addGlobalScope('MovIngreso', function ($query) {
            $query->where('MovTipo', 'E');
        });
    }

    public function storeDetalles($detalles, $aplicaUtilidades)
    {
        if (count($detalles) == 0) {
            throw new \Exception("No existe productos");
        }
        $currentDate = Carbon::now()->format('d-m-Y H:i:s');
        $concepto = $this->tipoConcepto;
        $porcentajeUtilidades = $concepto->AplicaUtilidades ? (float)Parametro::findKey('FARMACIA.PorcentajeUtilidades') : 0;
        $lnItem = 1;
        $newMovDetalles = collect([]);
        foreach ($detalles as $key => $detalle) {
            $detalle['IdAlmanceDestino'] = $this->idAlmacenDestino;
            $detalle['MovNumero'] = $this->MovNumero;
            $detalle['FechaMovimiento'] = $currentDate;
            $detalle['Item'] = $lnItem;
            if ($aplicaUtilidades && $porcentajeUtilidades > 0) {
                $detalle['PrecioCompraLote'] = $detalle['Precio'];
                $detalle['Precio'] = $detalle['Precio'] * (1 + ($porcentajeUtilidades / 100));
            }
            $farmMovDet = FarmMovimientoDetalle::storeIngreso($detalle);
            $lnItem++;
            $newMovDetalles->push($farmMovDet);
        }
        return $newMovDetalles;
    }

    public function anularDetalles($detallesWithSaldos, int $param220)
    {

        $currentDate = Carbon::now()->format('d-m-Y H:i:s');
        $detalles = $this->detalles;
        $idAlmacen = $this->idAlmacenDestino;
        foreach ($detalles as $key => $detalle) {
            //farmMovimientoDetalleAgregar
            $saldos = $detallesWithSaldos->where('IdProducto', $detalle->idProducto)
                ->where('IdProducto', $detalle->idProducto)
                ->where('Lote', $detalle->Lote)
                ->where('FechaVencimiento', $detalle->FechaVencimiento->format('Y-m-d'))
                ->where('IdTipoSalidaBienInsumo', $detalle->IdTipoSalidaBienInsumo)
                ->first();
            $saldos = $saldos['DBSaldos'];
            $fechaMinDespacho = Carbon::now()->addDays($param220);
            $saldos = $saldos->where('Lote', $detalle->Lote)->where('FechaVencimiento', $detalle->FechaVencimiento)
                ->where("Cantidad", ">", 0);
            $saldosPorVencer = $saldos->where('FechaVencimiento', '<=', $fechaMinDespacho->format('Y-m-d'));
            if ($saldosPorVencer->count() != 0) {
                throw ValidationException::withMessages([
                    "Detalles.$key.Cantidad" => "Stock del producto {$detalle->bien->Codigo} está vencido o por vencer"
                ]);
                // throw new \Exception("Stock del producto {$detalle->bien->Codigo} está vencido o por vencer");
            }
            $stockTotal = $saldos->sum('Cantidad');
            if ($stockTotal < $detalle->Cantidad) {
                $almacenDesc = $this->destino->descripcion;
                throw ValidationException::withMessages([
                    "Detalles.$key.Cantidad" => "Stock insuficiente del Producto Codigo: '{$detalle->bien->Codigo}' en el Almacen: '{$almacenDesc}'"
                ]);
                // throw new \Exception("Stock insuficiente del Producto Codigo: '{$detalle->bien->Codigo}' en el Almacen: '{$almacenDesc}'");
            }
            Saldo::actualizaSaldosPorProducto(
                'S',
                $idAlmacen,
                $detalle->idProducto,
                $detalle->Lote,
                $detalle->FechaVencimiento->format('d-m-Y'),
                $detalle->Cantidad,
                $detalle->Precio,
                $detalle->IdTipoSalidaBienInsumo,
                $detalle->RegistroSanitario
            );
            Saldo::actualizaSaldosMensual(
                'S',
                $idAlmacen,
                $detalle->idProducto,
                $detalle->Cantidad,
                $currentDate,
                $detalle->Lote,
                $detalle->FechaVencimiento->format('d-m-Y'),
                $detalle->Precio,
                $detalle->IdTipoSalidaBienInsumo
            );
        }
    }
}
