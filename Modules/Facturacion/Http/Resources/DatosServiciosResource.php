<?php

namespace Modules\Facturacion\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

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
        $ordenServicioPago  = $this->ordenServicio->ordenServicioPago;
        $catalagoServicio   = $this->catalogoServicioHosp->first();
        $tipoFinanciamiento = $this->tipoFinanciamiento;
        
        //dd($ordenServicioPago);

        return [
            'IdOrden'           => $this->idOrden,
            'IdProducto'        => $this->IdProducto,
            'Cantidad'          => $this->Cantidad,
            'Precio'            => $this->Precio,
            'PrecioSoat'        => $tipoFinanciamiento == 19 ? ($catalagoServicio ? number_format($catalagoServicio->PrecioUnitario,2,'.','') : '0.00') : '0.00',
            'CantidadSoat'      => '0',
            'ImporteSoat'       => '0.00',
            'PrecioSis'         => $tipoFinanciamiento == 2 ? ($catalagoServicio ? number_format($catalagoServicio->PrecioUnitario,2,'.','') : '0.00') : '0.00',
            'CantidadSis'       => $tipoFinanciamiento == 2 ? $this->Cantidad : '0',
            'ImporteSis'        => $tipoFinanciamiento == 2 ? number_format($this->Total,2,'.','') : '0.00',
            'Total'             => $this->Total,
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
            'ServicioFinanciamiento' => $this->servicioFinanciamiento,
        ];
    }
}
