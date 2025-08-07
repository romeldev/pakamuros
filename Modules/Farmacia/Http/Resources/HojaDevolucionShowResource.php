<?php

namespace Modules\Farmacia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class HojaDevolucionShowResource extends JsonResource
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
            'IdDevolucion' => $this->IdDevolucion,
            'IdEstadoDevolucion' => $this->IdEstadoDevolucion,
            'Estado' => $this->estado->Descripcion,
            'EstadoColor' => $this->estado->Color,
            'IdAlmacenOrigen' => $this->IdAlmacenOrigen,
            'AlmacenOrigen' => $this->Origen->descripcion,
            'IdAlmacenDestino' => $this->IdAlmacenDestino,
            'AlmacenDestino' => $this->Destino->descripcion,
            'FechaDevolucion' => $this->FechaDevolucion->format('Y-m-d H:i:s'),
            'IdCuenta' => $this->IdCuenta,
            'NroCama' => $this->NroCama,
            'Paciente' => $this->Paciente->ApellidosNombres,
            'NroDocumento' => $this->Paciente->NroDocumento,
            'NroHistoriaClinica' => $this->Paciente->NroHistoriaClinica,
            'FechaCreacion' => $this->created_at->format('Y-m-d H:i:s'),
            'Detalles' => $this->Detalles->map(function ($detalle) {
                return [
                    'IdDevolucionDetalle' => $detalle->IdDevolucionDetalle,
                    'MovNumero' => $detalle->MovNumero,
                    'MovTipo' => $detalle->MovTipo,
                    'DocumentoNumero' => $detalle->DocumentoNumero,
                    'IdTipoFinanciamiento' => $detalle->IdTipoFinanciamiento,
                    'FuenteFinanciamiento' => $detalle->FuenteFinanciamiento->Descripcion ?? null,
                    'TipoFinanciamiento' => $detalle->TipoFinanciamiento->Descripcion ?? null,
                    'TipoSalidaBienInsumo' => $detalle->TipoSalida->tipo ?? null,
                    'IdProducto' => $detalle->IdProducto,
                    'Codigo' => $detalle->Producto->Codigo,
                    'Nombre' => $detalle->Producto->Nombre,
                    'Cantidad' => $detalle->Cantidad,
                    'FechaVencimiento' => $detalle->FechaVencimiento->format('Y-m-d'),
                    'RegistroSanitario' => $detalle->RegistroSanitario,
                    'Lote' => $detalle->Lote,
                    'IdMotivoDevolucion' => $detalle->IdMotivoDevolucion,
                    'MotivoDevolucion' => $detalle->MotivoDevolucion->Descripcion,
                ];
            }),
        ];
    }
}
