<?php

namespace Modules\Center\Http\Resources\Json;

use Illuminate\Http\Resources\Json\JsonResource;

class SolicitudResource extends JsonResource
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
            'tipo' => $this->getTipoSolicitud(),
            'cpms_codigo' => $this->Producto->Codigo,
            'ciex_codigo' => $this->Diagnostico->Codigo,
            'cantidad_solicitada' => $this->CantidadPedida,
            'cantidad_despachada' => $this->CantidadDespachada,
            'indicaciones' => $this->observaciones,
        ];
    }

    public function getTipoSolicitud()
    {
        $grupoImg = [4, 20, 21, 22, 23];
        $grupoLab = [2, 3];
        $grupoProc = [2040];

        if(in_array($this->Receta->IdPuntoCarga, $grupoImg)){
            return 'img';
        }

        if(in_array($this->Receta->IdPuntoCarga, $grupoLab)){
            return 'lab';
        }

        if(in_array($this->Receta->IdPuntoCarga, $grupoProc)){
            return 'proc';
        }

        return 'otro';
    }
}
