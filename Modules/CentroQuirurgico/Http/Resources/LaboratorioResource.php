<?php

namespace Modules\CentroQuirurgico\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Laboratorio\Http\Resources\v1\OrdenListResources;

class LaboratorioResource extends JsonResource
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
            'IdOrdenLaboratorio' => $this->IdOrdenLaboratorio,
            'Orden' => OrdenListResources::collection($this->orden) ?? [],

        ];

        
    }

}
