<?php

namespace Modules\Farmacia\Http\Resources\NotaIngreso;

use Illuminate\Http\Resources\Json\JsonResource;

class NotaIngresoResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        $firstDet = $this->detalles->first();
        return [
            'MovNumero'             => $this->MovNumero,
            'MovTipo'               => $this->MovTipo,
            'DocumentoNumero'       => $this->DocumentoNumero,
            'Comprobante'           => $firstDet->DocumentoNumero ?? null,
            'RegistroSanitario'     => $firstDet->RegistroSanitario ?? null,
            'FechaCreacion'         => $this->fechaCreacion,
            'Estado'                => $this->estado->Estado,
            'EstadoColor'           => $this->idEstadoMovimiento == 1 ? 'success' : 'danger',
            'EstadoId'              => $this->idEstadoMovimiento,
            'TipoConcepto'          => $this->tipoConcepto->Concepto,
            'Total'                 => $this->Total,
            'Cuenta'                => $this->notaIngreso->idCuentaAtencion,
            'AlmacenOrigen'         => $this->origen->descripcion,
            'AlmacenDestino'        => $this->destino->descripcion,
            'TipoDocAbreviatura'    => $this->tipoDocumento->Abreviatura,
        ];
    }
}
