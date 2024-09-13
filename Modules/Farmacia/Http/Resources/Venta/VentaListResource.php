<?php

namespace Modules\Farmacia\Http\Resources\Venta;

use Illuminate\Http\Resources\Json\JsonResource;

class VentaListResource extends JsonResource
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
            'MovNumero'             => $this->movNumero,
            'MovTipo'               => $this->movTipo,
            'IdTipoFinanciamiento'  => $this->idTipoFinanciamiento,
            'TipoFinanciamiento'    => $this->tipoFinanciamiento->Descripcion,
            'IdFuenteFinanciamiento'=> $this->idFuenteFinanciamiento,
            'IdCuenta'              => $this->idCuentaAtencion,
            'IdPreVenta'            => $this->idPreVenta,
            'IdTipoReceta'          => $this->idTipoReceta,
            'IdPaciente'            => $this->idPaciente,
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
            'EsPreventa'            => false,
            'CanEdit'               => $this->canEdit(),
            'CanDelete'             => $this->canDelete(),
        ];
    }

    private function canEdit(){
        return $this->movimiento->idEstadoMovimiento === 1 && false;
    }

    private function canDelete(){
        return $this->movimiento->idEstadoMovimiento === 1;
    }
}
