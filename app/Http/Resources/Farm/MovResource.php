<?php

namespace App\Http\Resources\Farm;

use Illuminate\Http\Resources\Json\JsonResource;

class MovResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $movimiento = $this->movimiento;
        $venta = $movimiento->venta;
        $nroCuenta = null;
        $tipoOperacion = null;
        $paciente = null;
        if ($venta) {
            $paciente = needle($venta)->paciente;
            $nroCuenta = needle($venta)->idCuentaAtencion;
            $tipoOperacion = needle($venta)->tipoVenta ? (needle($venta)->tipoVenta == 'D' ? 'DIRECTA' : 'PREVENTA') : NULL;
        }else{
            $notaIngreso = $movimiento->notaIngreso;
            $paciente = needle($notaIngreso)->paciente;
            $nroCuenta = needle($notaIngreso)->idCuentaAtencion;
            $tipoOperacion = needle(needle($notaIngreso)->tipoCompra)->descripcion;
        }
        return [
            'movNumero'  => $this->MovNumero,
            'tipoMov'  => $this->MovTipo,
            'fechaCreacion'  => dateformat($this->movimiento->fechaCreacion, 'd-m-Y H:i'),
            'pacienteName' => needle($paciente)->FullName,
            'idAtencion'  => $nroCuenta,
            'tipoOperacion'   => $tipoOperacion,
            'tipoConcepto'  => $movimiento->tipoConcepto->Concepto,
            'item'  => $this->Item,
            'cantidad'  => $this->Cantidad,
            'precio'  => moneyFormat($this->Precio),
            'total'  => moneyFormat($this->Total),
            'insumoName' => $this->insumo->Nombre,
            'origen' => $movimiento->origen->descripcion,
            'idAlmacenOrigen' => $movimiento->idAlmacenOrigen,
            'idAlmacenDestino' => $movimiento->idAlmacenDestino,
            'destino' => $movimiento->destino->descripcion,
        ];
        return parent::toArray($request);
    }
}
