<?php

namespace Modules\Facturacion\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Facturacion\Models\EstadoFacturacion;
use Modules\Facturacion\Models\PuntoCarga;
use Modules\Facturacion\Models\TipoFinanciamiento;

class DatosServiciosResource extends JsonResource
{   

    public function toArray($request)
    {   

        $cantidadSoat   = 0;
        $precioSoat     = 0;
        $importeSoat    = 0;

        $precioSis      = 0; 
        $cantidadSis    = 0;
        $importeSis     = 0;

        $precioConv      = 0; 
        $cantidadConv    = 0;
        $importeConv     = 0;

        $esConvenio     = 'No';

        $ordenServicioPago  = $this->ordenServicio->ordenServicioPago;
        // precio de producto por su financiamineto
        $catalagoServicio   = $this->catalogoServicioHosp->filter(function ($item) {
                                                            return $item->IdTipoFinanciamiento == $this->tipoFinanciamiento->IdTipoFinanciamiento;
                                                        })->first();
        
        // precio de producto particular
        $catalagoParticular   = $this->catalogoServicioHosp->filter(function ($item) {
            return $item->IdTipoFinanciamiento == TipoFinanciamiento::PARTICULAR;
        })->first();

        $generaPago         = $this->tipoFinanciamiento->GeneraPago;

        if($generaPago != 1){
            $servicioFinanciado = $this->servicioFinanciamiento->first();
        }

        if ($generaPago == 2) { // SIS    
            $cantidadSis   = $servicioFinanciado->CantidadFinanciada ?? 0;
            $precioSis     = $servicioFinanciado->PrecioFinanciado ??  number_format($catalagoServicio->PrecioUnitario ?? 0 ,2,'.','');
            $importeSis    = $servicioFinanciado->TotalFinanciado ?? '0.00';
        }
        if($generaPago == 3){ // SOAT
            $cantidadSoat   = $servicioFinanciado->CantidadFinanciada ?? 0;
            $precioSoat     = $servicioFinanciado->PrecioFinanciado ?? number_format($catalagoServicio->PrecioUnitario ?? 0 ,2,'.','');
            $importeSoat    = $servicioFinanciado->TotalFinanciado ?? '0.00'; 
        }

        if($generaPago == 4){ // CONVENIO
            $cantidadConv   = $servicioFinanciado->CantidadFinanciada ?? 0;
            $precioConv     =  $servicioFinanciado->PrecioFinanciado ?? number_format($catalagoServicio->PrecioUnitario ?? 0 ,2,'.','');
            $importeConv    = $servicioFinanciado->TotalFinanciado ?? '0.00';
        }
        $cantidadDevolver   = $this->servicioDevoluciones->CantidadAdevolver ?? 0;
        $cantidad           = $this->Cantidad -$cantidadDevolver;

        if($generaPago == 1){
            $pago = $ordenServicioPago->servicioPagos->firstWhere('idProducto', $this->IdProducto);
            $totalPag = $pago->Precio;
        }
        $precio             = $generaPago == 1 ? $totalPag : $catalagoParticular->PrecioUnitario ?? null;
        
        if ($generaPago != 1 && $this->ordenServicio->puntoCarga->IdPuntoCarga == PuntoCarga::ADMISION_HOSP) {
            $precio = $precio / 24;
        }
        $total              = number_format($cantidad * $precio/*$this->Precio*/ ,2,'.','');

        return [
            'IdOrden'           => $this->idOrden,
            'IdProducto'        => $this->IdProducto,
            'Cantidad'          => $cantidad,
            'Precio'            => number_format($precio,4,'.',''),//$this->Precio,
            'PrecioSoat'        => number_format($precioSoat,2,'.',''),
            'CantidadSoat'      => $cantidadSoat,
            'ImporteSoat'       => number_format($importeSoat,2,'.',''),
            'PrecioSis'         => number_format($precioSis,2,'.',''),
            'CantidadSis'       => $cantidadSis,
            'ImporteSis'        => number_format($importeSis,2,'.',''),
            'PrecioConv'        => number_format($precioConv,2,'.',''),
            'CantidadConv'      => $cantidadConv,
            'ImporteConv'       => number_format($importeConv,2,'.',''),
            'Total'             => $total,
            'Financiamiento'    => $this->ordenServicio->tipoFinanciamiento,
            'PuntoCarga'        => $this->ordenServicio->puntoCarga,
            'Producto'          => $this->producto,
            'Estado'            => $this->ordenServicio->estado,
            'Servicio'          => $this->ordenServicio->servicioPaciente,
            'OrdenPago'         => $ordenServicioPago,
            'Comprobante'       =>  isset($ordenServicioPago->comprobante->NroSerie ) ? $ordenServicioPago->comprobante->NroSerie.'-'.$ordenServicioPago->comprobante->NroDocumento : '',
            'NroComprobante'    =>  isset($ordenServicioPago->comprobante->NroSerie ) ? $ordenServicioPago->comprobante->NroSerie.'-'.$ordenServicioPago->comprobante->NroDocumento : $this->idOrden,

            'FechaCreacion'     => $this->ordenServicio->FechaCreacion,
            'FechaDespacho'     => $this->ordenServicio->FechaDespacho,
            'CatalogoPrecio'    => number_format($catalagoServicio->PrecioUnitario ?? 0 ,2,'.',''),

            'CantPag'           => $this->Cantidad,
            'TotalPag'          =>  $generaPago == 1 ? ( in_array($ordenServicioPago->IdEstadoFacturacion,[EstadoFacturacion::PAGADO, EstadoFacturacion::ANULADO])  ? 0 :  $total) : '0.00',
            'tipofinanciamiento'    => $this->tipoFinanciamiento,
            //'Devoluciones'      => $this->servicioDevoluciones,
            'EsConvenio'    => $esConvenio,
        ];
    }
}
