<?php

namespace Modules\Susalud\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class IafasResource extends JsonResource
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
            "id" => $this->ID,
            "codigo" => $this->CO_IAFASCODE,
            "ruc" => $this->DE_IAFASRUCS,
            "nombre" => $this->NO_SHORTNAME,
            "descripcion" => $this->NO_IAFASNAME,
            "nombreAbreviado" => $this->NO_SHORTNAME,
            "direccion" => $this->DE_IAFASDIR1,
            "host" => $this->DE_HOSTNAME,
            "hostContingencia" => $this->DE_HOSTCONTI,
            "convenio" => $this->HAY_CONVENIO ?? false,
        ];
    }
}
