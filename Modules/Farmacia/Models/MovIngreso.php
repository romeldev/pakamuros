<?php

namespace Modules\Farmacia\Models;

use Carbon\Carbon;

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

    public function storeDetalles($detalles)
    {
        if (count($detalles) == 0) {
            throw new \Exception("No existe productos");
        }
        $currentDate = Carbon::now()->format('d-m-Y H:i:s');
        $lnItem = 1;
        $newMovDetalles = collect([]);
        foreach ($detalles as $key => $detalle) {
            $detalle['IdAlmanceDestino'] = $this->idAlmacenDestino;
            $detalle['MovNumero'] = $this->MovNumero;
            $detalle['FechaMovimiento'] = $currentDate;
            $detalle['Item'] = $lnItem;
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
        foreach ($detalles as $detalle) {
            //farmMovimientoDetalleAgregar
            $saldos = $detallesWithSaldos->where('IdProducto', $detalle->idProducto)->first();
            $saldos = $saldos['DBSaldos'];
            $fechaMinDespacho = Carbon::now()->addDays($param220);
            $saldos = $saldos->where('Lote', $detalle->LoteTrim)->where('FechaVencimiento', $detalle->FechaVencimiento);
            $saldosPorVencer = $saldos->where('FechaVencimiento', '<=', $fechaMinDespacho->format('Y-m-d'));
            if ($saldosPorVencer->count() != 0) {
                throw new \Exception("Stock del producto {$detalle->bien->Codigo} está vencido o por vencer");
            }
            $stockTotal = $saldos->sum('Cantidad');
            if ($stockTotal < $detalle->Cantidad) {
                throw new \Exception("No hay suficiente stock del producto {$detalle->bien->Codigo}");
            }
            Saldo::actualizaSaldosPorProducto(
                'S',
                $idAlmacen,
                $detalle->idProducto,
                $detalle->LoteTrim,
                $detalle->FechaVencimiento->format('d-m-Y'),
                $detalle->Cantidad,
                $detalle->Precio,
                $detalle->IdTipoSalidaBienInsumo
            );
            Saldo::actualizaSaldosMensual(
                'S',
                $idAlmacen,
                $detalle->idProducto,
                $detalle->Cantidad,
                $currentDate,
                $detalle->LoteTrim,
                $detalle->FechaVencimiento->format('d-m-Y'),
                $detalle->Precio,
                $detalle->IdTipoSalidaBienInsumo
            );
        }
    }
}
