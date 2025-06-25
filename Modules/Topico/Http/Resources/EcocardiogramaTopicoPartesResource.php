<?php

namespace Modules\Topico\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class EcocardiogramaTopicoPartesResource extends JsonResource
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
            'IdEcocardiogramaPartes' => $this->IdEcocardiogramaPartes,
            'IdEcocardiograma' => $this->IdEcocardiograma, // 🔴 ¡FK incluida!
            'Zona' => $this->Zona,
            'Nombre' => $this->Nombre,
            'Comentario' => $this->Comentario,
            'Numero' => $this->Numero
        ];
    }
}
