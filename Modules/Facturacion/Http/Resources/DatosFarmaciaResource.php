<?php

namespace Modules\Facturacion\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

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

        $catalagoBien       = is_object($this->catalogoBienInsumoHosp) ? $this->catalogoBienInsumoHosp->first() : null;
        $generaPago         = $this->tipoFinanciamiento->GeneraPago;

        if($generaPago != 1){
            $bienFinanciado =  $this->financiado;
        }
        if ($generaPago == 2) {
            $cantidadSis   = $bienFinanciado->CantidadFinanciada ?? 0;
            $precioSis     = $bienFinanciado->PrecioFinanciado ?? number_format($catalagoBien->PrecioUnitario ?? 0 ,2,'.','');
            $importeSis    = $bienFinanciado->TotalFinanciado ?? '0.00';
        }
        if($generaPago == 3){ // todo plan soat
            $cantidadSoat   = $bienFinanciado->CantidadFinanciada ?? 0;
            $precioSoat     = $bienFinanciado->PrecioFinanciado ?? number_format($catalagoBien->PrecioUnitario ?? 0 ,2,'.','');
            $importeSoat    = $bienFinanciado->TotalFinanciado ?? '0.00';
        }
        if($generaPago == 4){ // convenio
            $esConvenio     = 'Si';
            $cantidadConv   = $bienFinanciado->CantidadFinanciada ?? 0;
            $precioConv     = $bienFinanciado->PrecioFinanciado ?? number_format($catalagoBien->PrecioUnitario ?? 0 ,2,'.','');
            $importeConv    = $bienFinanciado->TotalFinanciado ?? '0.00';
        }


        $cantidadDevolver   = $this->devoluciones[0]->CantidadAdevolver ?? 0;//isset($this->devoluciones[0]->CantidadAdevolver) ? $this->devoluciones[0]->CantidadAdevolver : null;
        $cantidad           = $this->cantidad - $cantidadDevolver;
        $total              =  number_format($cantidad * $this->precio ,2,'.',''); //$cantidadDevolver ? ($cantidad * $this->precio ) : $this->total;

        return [
            'MovNumero'         => $this->MovNumero,
            'MovTipo'           => $this->MovTipo,
            'IdProducto'        => $this->idProducto,
            'Cantidad'          => $cantidad,
            'Precio'            => number_format($this->precio,2,'.',''),
            'PrecioSoat'        => $precioSoat, //$tipoFinanciamiento == 19 ? ($catalagoBien ? number_format($catalagoBien->PrecioUnitario,2,'.','') : '0.00') : '0.00',
            'CantidadSoat'      => $cantidadSoat,
            'ImporteSoat'       => $importeSoat,
            'PrecioSis'         => $precioSis, 
            'CantidadSis'       => $cantidadSis, 
            'ImporteSis'        => $importeSis, 
            'PrecioConv'        => $precioConv, 
            'CantidadConv'      => $cantidadConv,             
            'ImporteConv'       => $importeConv,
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

            //'BienesFinanciados' => $this->financiado,
        ];
    }
}
