<?php

namespace Modules\Facturacion\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use phpDocumentor\Reflection\Types\This;

class DatosServiciosResource extends JsonResource
{   
    /*protected $tipoFinanciamiento;

    public function __construct($resource, $tipoFinanciamiento)
    {
        parent::__construct($resource);
        $this->tipoFinanciamiento = $tipoFinanciamiento;
    }*/

    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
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
        $existe         = false;

        $ordenServicioPago  = $this->ordenServicio->ordenServicioPago;
        $catalagoServicio   = $this->catalogoServicioHosp->first();
        $generaPago         = $this->tipoFinanciamiento->GeneraPago;

        if($generaPago != 1){
            $servicioFinanciado = $this->servicioFinanciamiento->first();
            $existe             = isset($servicioFinanciado) ? true : false;
        }

        if ($generaPago == 2) { // SIS
           
            $cantidadSis   = $existe ? $servicioFinanciado->CantidadFinanciada : 0;
            $precioSis     = $existe ? $servicioFinanciado->PrecioFinanciado 
                                        : ($catalagoServicio ? number_format($catalagoServicio->PrecioUnitario,2,'.',''): 0.00 ); // si no existe en el plan se jala del catalago
            $importeSis    = $existe ? $servicioFinanciado->TotalFinanciado : 0;
        }
        if($generaPago == 3){ // todo plan soat
            $cantidadSoat   = $existe ? $servicioFinanciado->CantidadFinanciada : 0;
            $precioSoat     = $existe ? $servicioFinanciado->PrecioFinanciado 
                                        : ($catalagoServicio ? number_format($catalagoServicio->PrecioUnitario,2,'.',''): 0.00 ); 
            $importeSoat    = $existe ? $servicioFinanciado->TotalFinanciado : 0;
        }

        if($generaPago == 4){ // todo convenios
            $cantidadConv   = $existe ? $servicioFinanciado->CantidadFinanciada : 0;
            $precioConv     = $existe ? $servicioFinanciado->PrecioFinanciado 
                                        : ($catalagoServicio ? number_format($catalagoServicio->PrecioUnitario,2,'.',''): 0.00 );
            $importeConv    = $existe ? $servicioFinanciado->TotalFinanciado : 0;
            $esConvenio     = 'Si';
        }

        $cantidadDevolver   = isset($this->servicioDevoluciones->CantidadAdevolver) ? $this->servicioDevoluciones->CantidadAdevolver : null;
        $cantidad           = $cantidadDevolver ? ($this->Cantidad -$cantidadDevolver) : $this->Cantidad;
        $total              = $cantidadDevolver ? ($cantidad * $this->Precio ) : $this->Total;

        //dd($this->cantidad);

        return [
            'IdOrden'           => $this->idOrden,
            'IdProducto'        => $this->IdProducto,
            'Cantidad'          => $cantidad,
            'Precio'            => $this->Precio,
            'PrecioSoat'        => $precioSoat,
            'CantidadSoat'      => $cantidadSoat,
            'ImporteSoat'       => $importeSoat,
            'PrecioSis'         => $precioSis,
            'CantidadSis'       => $cantidadSis,
            'ImporteSis'        => $importeSis,
            'PrecioConv'        => $precioConv,
            'CantidadConv'      => $cantidadConv,
            'ImporteConv'       => $importeConv,
            'Total'             => $total,
            'Financiamiento'    => $this->ordenServicio->tipoFinanciamiento,
            'PuntoCarga'        => $this->ordenServicio->puntoCarga,
            //'OrdenServicio'     => $this->ordenServicio,
            'Producto'          => $this->producto,
            'Estado'            => $this->ordenServicio->estado,
            'Servicio'          => $this->ordenServicio->servicioPaciente,
            'OrdenPago'         => $ordenServicioPago,
            'Comprobante'       =>  isset($ordenServicioPago->comprobante->NroSerie ) ? $ordenServicioPago->comprobante->NroSerie.'-'.$ordenServicioPago->comprobante->NroDocumento : '',
            'NroComprobante'    =>  isset($ordenServicioPago->comprobante->NroSerie ) ? $ordenServicioPago->comprobante->NroSerie.'-'.$ordenServicioPago->comprobante->NroDocumento : $this->idOrden,

            'FechaCreacion'     => $this->ordenServicio->FechaCreacion,
            'FechaDespacho'     => $this->ordenServicio->FechaDespacho,
            'CatalogoPrecio'    => $catalagoServicio ? number_format($catalagoServicio->PrecioUnitario,2,'.','') : '0.00',

            'CantPag'           => $this->Cantidad,
            'TotalPag'          => isset($ordenServicioPago->idOrdenPago) ? ($ordenServicioPago->idComprobantePago ? '0.00' : $this->Total ) : '0.00',
            //'ServicioFinanciamiento' => $this->servicioFinanciamiento->first(),
            'tipofinanciamiento'    => $this->tipoFinanciamiento,
            'Devoluciones'      => $this->servicioDevoluciones,
            'EsConvenio'    => $esConvenio,
            //'ordenServicio' => $this->ordenServicio,
        ];
    }
}
