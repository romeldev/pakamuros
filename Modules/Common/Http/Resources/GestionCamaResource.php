<?php

namespace Modules\Common\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class GestionCamaResource extends JsonResource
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
            'IdCama' => $this->IdCama,
            'Codigo' => $this->Codigo,
            'Estado' => $this->Estado,
            'CodigoFisico' => $this->CodigoFisico,
            'ServProp' => $this->servicioCamasProp->Nombre ?? null,
            'IdServicioPropietario' => $this->IdServicioPropietario,
            'ServActual' => $this->servicioCamas->Nombre ?? null,
            'IdServicioUbicacionActual' => $this->IdServicioUbicacionActual,
            'IdTiposCama' => $this->IdTiposCama,
            'TipoCama' => $this->tipocama->Descripcion,
            'IdEstadoCama' => $this->IdEstadoCama,
            'IdCondicionOcupacion' => $this->IdCondicionOcupacion,
            'EstadoCama' => $this->estado_cama->Descripcion,
            'IdPaciente' => $this->IdPaciente,
            'pacienteCama' => $this->pacienteCamas->ApellidosNombres ?? null,
            'EsVirtual' => $this->EsVirtual,

        ];
    }
}
