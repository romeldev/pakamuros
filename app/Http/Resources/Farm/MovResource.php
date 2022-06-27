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
        $paciente = needle($venta)->paciente;
        return [
            'movNumero'  => $this->MovNumero,
            'tipoMov'  => $this->MovTipo,
            'fechaCreacion'  => dateformat($this->movimiento->fechaCreacion, 'd-m-Y H:i'),
            'pacienteName' => needle($paciente)->FullName,
            'idAtencion'  => needle($venta)->idCuentaAtencion,
            'tipoVenta'   => needle($venta)->tipoVenta ? (needle($venta)->tipoVenta == 'D' ? 'DIRECTA' : 'PREVENTA') : NULL,
            'item'  => $this->Item,
            'cantidad'  => $this->Cantidad,
            'precio'  => moneyFormat($this->Precio),
            'total'  => moneyFormat($this->Total),
            'insumoName' => $this->insumo->Nombre,
        ];
        return parent::toArray($request);
    }
}
