<?php

namespace Modules\Caja\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class FarmPreventaResource extends JsonResource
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
            'IdPreventa'           => $this->idPreventa,
            'IdAlmacen'            => $this->idAlmacen,
            'IdVendedor'           => $this->idVendedor,
            'IdPaciente'           => $this->idPaciente,
            'IdTipoFinanciamiento' => $this->idTipoFinanciamiento,
            'Total'                => $this->Total,
            'IdDiagnostico'        => $this->idDiagnostico,
            'IdTipoReceta'         => $this->idTipoReceta,
            'IdCuentaAtencion'     => $this->idCuentaAtencion,
            'IdPrescriptor'        => $this->idPrescriptor,
            'FechaCreacion'        => dateFormat($this->FechaCreacion, 'Y-m-d'),
            'HoraCreacion'         => $this->HoraCreacion,
            'IdUsuario'            => $this->idUsuario,
            'FechaModificacion'    => dateFormat($this->FechaModificacion, 'Y-m-d'),
            'IdUsuarioModifica'    => $this->idUsuarioModifica,
            'IdEstadoPreventa'     => $this->idEstadoPreventa,
            'ImporteExonerado'     => 0,
            'FechaHoraPrescribe'   => dateFormat($this->FechaHoraPrescribe, 'Y-m-d H:i:s'),
            'detalles'             => FarmPreVentaDetalleResource::collection($this->detalles),
        ];
    }
}
