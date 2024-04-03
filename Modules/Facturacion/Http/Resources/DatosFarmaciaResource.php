<?php

namespace Modules\Facturacion\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class DatosFarmaciaResource extends JsonResource
{   

    public function toArray($request)
    {   

        $catalagoBien       = $this->catalogoBienInsumoHosp->first();
        $tipoFinanciamiento = $this->tipoFinanciamiento;
        $cantidadDevolver   = isset($this->devoluciones[0]->CantidadAdevolver) ? $this->devoluciones[0]->CantidadAdevolver : null;
        $cantidad           = $cantidadDevolver ? ($this->cantidad -$cantidadDevolver) : $this->cantidad;
        $total              = $cantidadDevolver ? ($cantidad * $this->precio ) : $this->total;

        return [
            'MovNumero'         => $this->MovNumero,
            'MovTipo'           => $this->MovTipo,
            'IdProducto'        => $this->idProducto,
            'Cantidad'          => $cantidad,
            'Precio'            => number_format($this->precio,2,'.',''),
            'PrecioSoat'        => $tipoFinanciamiento == 19 ? ($catalagoBien ? number_format($catalagoBien->PrecioUnitario,2,'.','') : '0.00') : '0.00',
            'CantidadSoat'      => '0',
            'ImporteSoat'       => '0.00',
            'PrecioSis'         => $tipoFinanciamiento == 2 ? ($catalagoBien ? number_format($catalagoBien->PrecioUnitario,2,'.','') : '0.00') : '0.00',
            'CantidadSis'       => $tipoFinanciamiento == 2 ? $cantidad : '0',
            'ImporteSis'        => $tipoFinanciamiento == 2 ? number_format($cantidad * $catalagoBien->PrecioUnitario ,2,'.','') : '0.00',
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
            'TotalPag'          => isset($this->ordenBien->idOrden) ? ($this->ordenBien->idComprobantePago ? '0.00' : $total ) : '0.00'
            //'Devolucion'        => $this->devoluciones,
        ];
    }
}
