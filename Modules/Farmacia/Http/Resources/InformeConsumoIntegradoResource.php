<?php

namespace Modules\Farmacia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class InformeConsumoIntegradoResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'IdProducto'        => $this->IdProducto,
            'FechaIni'          => $this->FechaIni,
            'FechaFin'          => $this->FechaFin,
            'Codigo'            => trim($this->Codigo),
            // 'TipoSalida'        => trim($this->TipoSalida->tipo),
            'Insumo'            => capitalize($this->Nombre),
            'FormaFarmaceutica' => capitalize($this->FormaFarmaceutica),
            'PrecioCompra'      => (float)$this->PrecioCompra,
            'PrecioOperacion'   => (float)$this->PrecioOperacion,
            'SaldoPrevio'       => (int)$this->SaldoPrevio,
            'Ingreso'           => (int)$this->Entradas,
            'Saldo'             => (int)$this->Saldo,
            'Venta'             => (int)$this->Ventas,
            'Sis'               => (int)$this->SIS,
            'InterSan'          => (int)$this->Intersan,
            'FacPerd'           => (int)$this->FacPerd,
            'DefNac'            => (int)$this->DefNac,
            'Exo'               => (int)$this->Exo,
            'Soat'              => (int)$this->Soat,
            'CredHosp'          => (int)$this->CredHosp,
            'OtrosConv'         => (int)$this->OtrConv,
            'Devolucion'        => (int)$this->Devol,
            'Vencido'           => (int)$this->Vencido,
            'Merma'             => (int)$this->Merma,
            'Distri'            => (int)$this->Distribucion,
            'Transf'            => (int)$this->Transferencia,
            'VentaInst'         => (int)$this->VentaInst,
            'DevVen'            => (int)$this->DevVen,
            'DevMerma'          => (int)$this->DevMerma,
            'OtrasSal'          => (int)$this->OtrSal,
            'Total'             => (int)$this->TotalSalidas,
            'StockFin'          => (int)$this->StockFin,
            'FecExp'            => $this->FechaVencimiento,
            'Requerimiento'     => (int)$this->Requerimiento,
            'DoSaldo'           => (int)$this->DonacionSaldo,
            'DoIngre'           => (int)$this->DonacionIngreso,
            'DoCon'             => (int)$this->DonacionSalida,
            'DoOtr'             => (int)$this->DonacionOtroSalida,
            'DoTot'             => (int)$this->DonacionTotalSalida,
            'DoStk'             => (int)$this->StockFinDonacion,
            'DoFecExp'          => $this->FechaVencimiento,
        ];
    }

}
