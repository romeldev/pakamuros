<?php

namespace Modules\Farmacia\Http\Resources\IntervSanitaria;

use Illuminate\Http\Resources\Json\JsonResource;

class IntervSanitariaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        dd($this->MovNumero, $this->MovTipo);
        return [
            'MovNumero'             => $this->MovNumero,
            'MovTipo'               => $this->MovTipo,
            'DocumentoNumero'       => $this->DocumentoNumero,
            'FechaCreacion'         => $this->fechaCreacion->format('Y-m-d H:i'),
            'Estado'                => $this->estado->Estado,
            'EstadoColor'           => $this->idEstadoMovimiento == 1 ? 'success' : 'error',
            'EstadoId'              => $this->idEstadoMovimiento,
            'TipoConcepto'          => $this->tipoConcepto->Concepto,
            'Total'                 => $this->Total,
            'AlmacenOrigen'         => $this->origen->descripcion,
            'AlmacenDestino'        => $this->destino->descripcion,
            'TipoDocAbreviatura'    => $this->tipoDocumento->Abreviatura,
            'Paciente'              => $this->programa->paciente->ApellidosNombres,
        ];
    }
}
