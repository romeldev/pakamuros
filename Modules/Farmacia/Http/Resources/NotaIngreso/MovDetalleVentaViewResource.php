<?php

namespace Modules\Farmacia\Http\Resources\NotaIngreso;

use Illuminate\Http\Resources\Json\JsonResource;

class MovDetalleVentaViewResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        $devoluciones = $this->Devoluciones
            ->where('idProducto', $this->idProducto)
            ->where('FechaVencimiento', $this->FechaVencimiento)
            ->where('IdTipoSalidaBienInsumo', $this->IdTipoSalidaBienInsumo)
            ->where('IdEstadoDevolucion', 2)
            ->where('Lote', $this->Lote);

        $cantDevuelta = $devoluciones->sum('CantidadAdevolver');
        return [
            'Key'                       => implode('-', [
                $this->MovNumero,
                $this->DocumentoNumero,
                $this->idProducto,
                $this->RegistroSanitario,
                $this->Lote,
                $this->FechaVencimiento->format('Y-m-d'),
            ]),
            'Item'                      => $this->Item,
            'MovNumero'                 => $this->MovNumero,
            'MovTipo'                   => $this->MovTipo,
            'Lote'                      => $this->Lote,
            'FechaVencimiento'          => $this->FechaVencimiento->format('Y-m-d'),
            'Cantidad'                  => $this->Cantidad,
            'Precio'                    => $this->Precio,
            'Total'                     => $this->Total,
            'RegistroSanitario'         => $this->RegistroSanitario,
            'DocumentoNumero'           => $this->DocumentoNumero,
            'FechaDocumento'            => $this->fechaCreacion->format('Y-m-d H:i'),
            'IdProducto'                => $this->idProducto,
            'AlmacenOrigen'             => $this->Origen->descripcion,
            'IdAlmacenOrigen'           => $this->idAlmacenOrigen,
            'IdTipoSalidaBienInsumo'    => $this->IdTipoSalidaBienInsumo,
            'TipoSalidaBienInsumo'      => $this->TipoSalida->tipo,
            'IdTipoFinanciamiento'      => $this->idTipoFinanciamiento,
            'IdFuenteFinanciamiento'    => $this->idFuenteFinanciamiento,
            //Relaciones
            'Codigo'                    => $this->Codigo,
            'Nombre'                    => $this->Nombre,
            'SaldoFarm'                 => $this->Saldos->sum('cantidad'),
            'IdOrden'                   => $this->idOrden ?? null,
            'FuenteFinanciamiento'      => $this->FuenteFinanciamiento->Descripcion,
            'TipoFinanciamiento'        => $this->TipoFinanciamiento->Descripcion,
            'GeneraReciboPago'          => $this->TipoFinanciamiento->GeneraReciboPago,
            // 'BienesFinanciados' => $this->BienesFinanciados,
            'CantidadDevuelta'  => $cantDevuelta,
            'DevolucionDetalles' => MovDetalleValueResource::collection($devoluciones),
        ];
    }
}
