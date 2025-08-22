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
            'IdServicioGeneral' => $this->servicioCamas->tipoServicio->IdTipoServicio ?? null,
            'IdServicioUbicacionActual' => $this->IdServicioUbicacionActual,
            'IdServicioGeneral2' => $this->servicioCamas->tipoServicio->IdTipoServicio ?? null,
            'IdTiposCama' => $this->IdTiposCama,
            'TipoCama' => $this->tipocama->Descripcion  ?? null,
            'IdEstadoCama' => $this->IdEstadoCama,
            'IdCondicionOcupacion' => $this->IdCondicionOcupacion,
            'EstadoCama' => $this->estado_cama->Descripcion ?? null,
            'IdPaciente' => $this->IdPaciente,
            'pacienteCama' => $this->pacienteCamas->ApellidosNombres ?? null,
            'EsVirtual' => $this->EsVirtual,
            'EsAislado' => $this->EsAislado,
            'Color' => $this->estado_cama->Color ?? null,
        ];
    }
}
