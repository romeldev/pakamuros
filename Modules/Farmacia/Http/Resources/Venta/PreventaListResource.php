<?php

namespace Modules\Farmacia\Http\Resources\Venta;

use Illuminate\Http\Resources\Json\JsonResource;

class PreventaListResource extends JsonResource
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
            'PreventaNumero'        => $this->idPreventa.'F',
            'MovNumero'             => $this->movNumero,
            'MovTipo'               => $this->movTipo,
            'IdTipoFinanciamiento'  => $this->idTipoFinanciamiento,
            'TipoFinanciamiento'    => $this->tipoFinanciamiento->Descripcion,
            'IdFuenteFinanciamiento'=> $this->idFuenteFinanciamiento,
            'IdCuenta'              => $this->idCuentaAtencion,
            'IdPreVenta'            => $this->idPreventa,
            'IdTipoReceta'          => $this->idTipoReceta,
            'Paciente'              => $this->paciente->ApellidosNombres ?? $this->PacienteExt,
            'NroHistoriaClinica'    => $this->paciente->NroHistoriaClinica ?? null,
            'FechaCreacion'         => $this->FechaCreacion->format('Y-m-d') . ' ' . $this->HoraCreacion,
            'IdEstadoPreventa'      => $this->idEstadoPreventa,
            'EstadoColor'           => $this->idEstadoPreventa === 0 ? 'error' : ($this->idEstadoPreventa === 2 ? 'success' : 'warning'),
            'Estado'                => $this->estado->Estado,
            'Total'                 => $this->Total,
            'IdAlmacenOrigen'       => $this->idAlmacen,
            'FarmaciaOrigen'        => $this->almacen->descripcion,
            'Usuario'               => $this->vendedor->FullName,
            'EsPreventa'            => true,
            'CanEdit'               => $this->canEdit(),
            'CanDelete'             => $this->canDelete(),
        ];
    }

    private function canEdit(){
        return $this->idEstadoPreventa === 1;
    }

    private function canDelete(){
        return $this->idEstadoPreventa === 1;
    }
}
