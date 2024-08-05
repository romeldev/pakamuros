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
            'TipoSalida'        => trim($this->TipoSalida->tipo),
            'Insumo'            => capitalize($this->Nombre),
            'FormaFarmaceutica' => capitalize($this->FormaFarmaceutica),
            'PrecioCompra'      => $this->PrecioCompra,
            'PrecioOperacion'   => $this->PRECIO_OPERACION,
            'Ingreso'           => $this->INGRE,
            'Saldo'             => $this->SALDO,
            'Venta'             => $this->VENTA,
            'Sis'               => $this->SIS,
            'InterSan'          => $this->INTER_SAN,
            'FacPerd'           => $this->FAC_PERD,
            'DefNac'            => $this->DEFNAC,
            'Exo'               => $this->EXO,
            'Soat'              => $this->SOAT,
            'CredHosp'          => $this->CREDHOSP,
            'OtrosConv'         => $this->OTR_CONV,
            'Devolucion'        => $this->DEVOL,
            'Vencido'           => $this->VENCIDO,
            'Merma'             => $this->MERMA,
            'Distri'            => $this->DISTRI,
            'Transf'            => $this->TRANSF,
            'VentaInst'         => $this->VENTAINST,
            'DevVen'            => $this->DEV_VEN,
            'DevMerma'          => $this->DEV_MERMA,
            'OtrasSal'          => $this->OTRAS_SAL,
            'Total'             => $this->TOTAL,
            'StockFin'          => $this->STOCK_FIN,
            'FecExp'            => $this->FEC_EXP,
            'Requerimiento'     => $this->REQUERIMIENTO,
            'DoSaldo'           => $this->DO_SALDO,
            'DoIngre'           => $this->DO_INGRE,
            'DoCon'             => $this->DO_CON,
            'DoOtr'             => $this->DO_OTR,
            'DoTot'             => $this->DO_TOT,
            'DoStk'             => $this->DO_STK,
            'DoFecExp'          => $this->DO_FECEXP,
        ];
    }

}
