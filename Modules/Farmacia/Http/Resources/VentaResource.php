<?php

namespace Modules\Farmacia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class VentaResource extends JsonResource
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
            'TipoVenta'             => $this->tipoVenta,
            'MovNumero'             => $this->movNumero,
            'MovTipo'               => $this->movTipo,
            'IdPrescriptor'         => $this->idPrescriptor,
            'IdTipoFinanciamiento'  => $this->idTipoFinanciamiento,
            'TipoFinanciamiento'    => $this->tipoFinanciamiento->Descripcion,
            'IdFuenteFinanciamiento'=> $this->idFuenteFinanciamiento,
            'IdCuentaAtencion'      => $this->idCuentaAtencion,
            'IdPreVenta'            => $this->idPreVenta,
            'IdCuentaAtencion'      => $this->idCuentaAtencion,
            'IdTipoReceta'          => $this->idTipoReceta,
            'Paciente'              => $this->paciente->FullName ?? null,
            'NroHistoriaClinica'    => $this->paciente->NroHistoriaClinica ?? null,
            'Movimiento'            => $this->movimiento,
            'FechaCreacion'         => $this->movimiento->fechaCreacion->format('Y-m-d H:i'),
            'DocumentoNumero'       => $this->movimiento->DocumentoNumero,
            'DocumentoIdtipo'       => $this->movimiento->DocumentoIdtipo,
            'DocumentoTipo'         => $this->movimiento->tipoDocumento,
            'EstadoColor'           => $this->movimiento->idEstadoMovimiento === 0 ? 'error' : 'success',
            'Estado'                => $this->movimiento->estado->Estado,
            'IdEstado'              => $this->movimiento->idEstadoMovimiento,
            'Usuario'               => $this->movimiento->empleado->FullName,
            'Total'                 => $this->movimiento->Total,
            'IdAlmacenOrigen'       => $this->movimiento->idAlmacenOrigen,
            'FarmaciaOrigen'        => $this->movimiento->origen->descripcion,
            'detalles'              => $this->detalles,
            'EsPreventa'            => false,
        ];
    }
}
