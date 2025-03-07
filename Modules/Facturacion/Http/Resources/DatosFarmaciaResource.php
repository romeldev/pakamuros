<?php

namespace Modules\Facturacion\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Facturacion\Models\TipoFinanciamiento;

class DatosFarmaciaResource extends JsonResource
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

        $catalagoBien       = $this->catalogoBienInsumoHosp->filter(function ($item) {
                                    return $item->IdTipoFinanciamiento == $this->tipoFinanciamiento->IdTipoFinanciamiento;
                                })->first();
        
        // precio de producto particular
        $catalagoParticular   = $this->catalogoBienInsumoHosp->filter(function ($item) {
                                    return $item->IdTipoFinanciamiento == TipoFinanciamiento::PARTICULAR;
                                })->first();

        $generaPago         = $this->tipoFinanciamiento->GeneraPago;

        if($generaPago != 1){
            $bienFinanciado =  $this->financiado;
        }
        if ($generaPago == 2) { // SIS
            $cantidadSis   = $bienFinanciado->CantidadFinanciada ?? 0;
            $precioSis     = $bienFinanciado->PrecioFinanciado ?? number_format($catalagoBien->PrecioUnitario ?? 0 ,2,'.','');
            $importeSis    = $bienFinanciado->TotalFinanciado ?? '0.00';
        }
        if($generaPago == 3){ // SOAT
            $cantidadSoat   = $bienFinanciado->CantidadFinanciada ?? 0;
            $precioSoat     = $bienFinanciado->PrecioFinanciado ?? number_format($catalagoBien->PrecioUnitario ?? 0 ,2,'.','');
            $importeSoat    = $bienFinanciado->TotalFinanciado ?? '0.00';
        }
        if($generaPago == 4){ // CONVENIO
            $esConvenio     = 'Si';
            $cantidadConv   = $bienFinanciado->CantidadFinanciada ?? 0;
            $precioConv     = $bienFinanciado->PrecioFinanciado ?? number_format($catalagoBien->PrecioUnitario ?? 0 ,2,'.','');
            $importeConv    = $bienFinanciado->TotalFinanciado ?? '0.00';
        }

        if($generaPago == 1){
            $pago = $this->ordenBien->detalles->firstWhere('IdProducto', $this->idProducto);
            $totalPag = $pago->PrecioVenta;
        }


        $cantidadDevolver   = $this->devoluciones[0]->CantidadAdevolver ?? 0;
        $cantidad           = $this->cantidad - $cantidadDevolver;
        $precio             = $generaPago == 1 ?  $totalPag : $catalagoParticular->PrecioUnitario ?? $this->precio;
        $total              =  number_format($cantidad * $precio/*$this->precio*/ ,2,'.','');

        return [
            'MovNumero'         => $this->MovNumero,
            'MovTipo'           => $this->MovTipo,
            'IdProducto'        => $this->idProducto,
            'Cantidad'          => $cantidad,
            'Precio'            => number_format($precio/*$this->precio*/,4,'.',''),
            'PrecioSoat'        => $precioSoat,
            'CantidadSoat'      => $cantidadSoat,
            'ImporteSoat'       => number_format($importeSoat,2,'.',''), 
            'PrecioSis'         => $precioSis, 
            'CantidadSis'       => $cantidadSis, 
            'ImporteSis'        => number_format($importeSis,2,'.',''), 
            'PrecioConv'        => $precioConv, 
            'CantidadConv'      => $cantidadConv,             
            'ImporteConv'       => number_format($importeConv,2,'.',''),
            'Total'             => $total,
            'Financiamiento'    => $this->venta->tipoFinanciamiento,
            'PuntoCarga'        => 'Farmacia',
            'Producto'          => $this->bien,
            'Estado'            => isset($this->ordenBien->idOrden) ? $this->ordenBien->estadoFacturacion->Descripcion : 'Pagado', // revisar
            'Servicio'          => $this->venta->servicioPaciente,
            'Comprobante'       => $this->movimiento->DocumentoNumero,
            'NroComprobante'    => $this->movimiento->DocumentoNumero,

            'FechaCreacion'     => $this->movimiento->fechaCreacion,
            'FechaDespacho'     => $this->movimiento->fechaCreacion,
            'CatalogoPrecio'    => $catalagoBien ? number_format($catalagoBien->PrecioUnitario,2,'.','') : '0.00',
            'Almacen'           => $this->movimiento->origen,
            'CantidadDevuelta'  => $cantidadDevolver ? $cantidadDevolver : 0,
            'OrdenBien'         => $this->ordenBien,

            'CantPag'           => $cantidad,
            'TotalPag'          => isset($this->ordenBien->idOrden) ? ($this->ordenBien->idComprobantePago ? '0.00' : $total ) : '0.00',
            'EsConvenio'        => $esConvenio,
            //'Devolucion'        => $this->devoluciones,
        ];
    }
}
