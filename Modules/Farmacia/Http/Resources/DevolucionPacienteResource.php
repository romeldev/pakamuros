<?php

namespace Modules\Farmacia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class DevolucionPacienteResource extends JsonResource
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
            // 'Comprobante'           => $this->documentoView->DocumentoNumero ?? null,
            'Comprobante'           => null,
            'RegistroSanitario'     => null,
            'FechaCreacion'         => $this->fechaCreacion->format('Y-m-d H:i'),
            'Estado'                => $this->estado->Estado,
            'EstadoColor'           => $this->idEstadoMovimiento == 1 ? 'success' : 'error',
            'EstadoId'              => $this->idEstadoMovimiento,
            'IdTipoConcepto'        => $this->idTipoConcepto,
            'TipoConcepto'          => $this->tipoConcepto->Concepto,
            'Total'                 => $this->Total,
            'Cuenta'                => $this->notaIngreso->idCuentaAtencion,
            'AlmacenOrigen'         => $this->origen->descripcion,
            'AlmacenDestino'        => $this->destino->descripcion,
            'TipoDocAbreviatura'    => $this->tipoDocumento->Abreviatura,
            'Empleado'              => $this->empleado->ApellidosNombres,
        ];
    }
}
