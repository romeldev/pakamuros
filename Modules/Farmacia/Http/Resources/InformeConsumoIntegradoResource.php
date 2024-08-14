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
            'DevVenta'          => (int)$this->DevPart,
            'TotalVenta'        => (int)$this->Ventas - (int)$this->DevPart,
            'Sis'               => (int)$this->SIS,
            'DevSis'            => (int)$this->DevSis,
            'TotalSis'          => (int)$this->SIS - (int)$this->DevSis,
            'InterSan'          => (int)$this->Intersan,
            'FacPerd'           => (int)$this->FacPerd,
            'DefNac'            => (int)$this->DefNac,
            'Exo'               => (int)$this->Exo,
            'Soat'              => (int)$this->Soat,
            'DevSoat'           => (int)$this->DevSoat,
            'TotalSoat'         => (int)$this->Soat - (int)$this->DevSoat,
            'CredHosp'          => (int)$this->CredHosp,
            'DevCredHosp'       => (int)$this->DevCredHosp,
            'TotalCredHosp'     => (int)$this->CredHosp - (int)$this->DevCredHosp,
            'OtrosConv'         => (int)$this->OtrConv,
            'DevOtrConv'        => (int)$this->DevOtrConv,
            'TotalOtrosConv'    => (int)$this->OtrConv - (int)$this->DevOtrConv,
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
