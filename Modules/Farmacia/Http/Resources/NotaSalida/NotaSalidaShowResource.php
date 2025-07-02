<?php

namespace Modules\Farmacia\Http\Resources\NotaSalida;

use Illuminate\Http\Resources\Json\JsonResource;

class NotaSalidaShowResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        $detalles = $this->Detalles->sortBy('Item');
        // $detalles = $detalles->map(function ($detalle) {
        //     $detalle->bien->saldos = $detalle->bien->saldos->where('idAlmacen', $this->idAlmacenOrigen)->where('cantidad', '>', 0);
        //     return $detalle;
        // });
        return [
            'MovNumero'             => $this->MovNumero,
            'MovTipo'               => $this->MovTipo,
            'FechaCreacion'         => $this->fechaCreacion->format('d-m-Y H:i'),
            'EstadoColor'           => $this->idEstadoMovimiento == 1 ? 'success' : 'danger',
            'EstadoId'              => $this->idEstadoMovimiento,
            'Estado'                => $this->Estado->Estado,
            'IdEstadoRecepcion'     => $this->IdEstadoRecepcion,
            'EstadoRecepcion'       => $this->EstadoRecepcion->Descripcion,
            'EstadoRecepcionColor'  => $this->EstadoRecepcion->Color,
            'IdAlmacenOrigen'       => $this->idAlmacenOrigen,
            'AlmacenOrigen'         => $this->Origen->descripcion,
            'IdAlmacenDestino'      => $this->idAlmacenDestino,
            'AlmacenDestino'        => $this->Destino->descripcion,
            'IdTipoConcepto'        => $this->idTipoConcepto,
            //
            'DocumentoIdTipo'       => $this->DocumentoIdtipo,
            'Observaciones'         => $this->Observaciones,
            //
            'DocumentoNumero'       => $this->DocumentoNumero,
            //
            'Detalles'              => DetalleShowResource::collection($detalles),
            'Total'                 => $this->Total,
        ];
    }
}
