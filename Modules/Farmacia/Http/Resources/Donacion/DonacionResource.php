<?php

namespace Modules\Farmacia\Http\Resources\Donacion;

use Illuminate\Http\Resources\Json\JsonResource;

class DonacionResource extends JsonResource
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
            'MovNumero'             => $this->MovNumero,
            'MovTipo'               => $this->MovTipo,
            'DocumentoNumero'       => $this->DocumentoNumero,
            'Comprobante'           => null,
            'RegistroSanitario'     => null,
            'FechaCreacion'         => $this->fechaCreacion->format('Y-m-d H:i'),
            'Estado'                => $this->estado->Estado,
            'EstadoColor'           => $this->idEstadoMovimiento == 1 ? 'success' : 'error',
            'EstadoId'              => $this->idEstadoMovimiento,
            'TipoConcepto'          => $this->tipoConcepto->Concepto,
            'Total'                 => $this->Total,
            'AlmacenOrigen'         => $this->origen->descripcion,
            'AlmacenDestino'        => $this->destino->descripcion,
            'TipoDocAbreviatura'    => $this->tipoDocumento->Abreviatura,
            'Paciente'              => $this->donacion->paciente->ApellidosNombres,
            'NroHistoriaClinica'    => $this->donacion->paciente->NroHistoriaClinica,
        ];
    }
}
