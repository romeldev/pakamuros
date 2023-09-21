<?php

namespace Modules\Facturacion\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class OrdenServicioResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'IdOrden' => $this->IdOrden,
            'IdPuntoCarga' => $this->IdPuntoCarga,
            'IdPaciente' => $this->IdPaciente,
            'IdCuentaAtencion' => $this->IdCuentaAtencion,
            'IdServicioPaciente' => $this->IdServicioPaciente,
            'IdTipoFinanciamiento' => $this->idTipoFinanciamiento,
            'IdFuenteFinanciamiento' => $this->idFuenteFinanciamiento,
            'FechaCreacion' => $this->FechaCreacion,
            'IdUsuario' => $this->IdUsuario,
            'FechaDespacho' => $this->FechaDespacho,
            'IdUsuarioDespacho' => $this->IdUsuarioDespacho,
            'IdEstadoFacturacion' => $this->IdEstadoFacturacion,
            'FechaHoraRealizaCpt' => $this->FechaHoraRealizaCpt,


            'NroHistoria' => $this->Paciente->NroHistoria,
            'Paciente' => $this->Paciente->ApellidosNombres,
            'EstadoFacturacion' => $this->EstadoFacturacion->Descripcion,
        ];
    }
}
