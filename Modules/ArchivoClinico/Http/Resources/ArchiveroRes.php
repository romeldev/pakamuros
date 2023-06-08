<?php

namespace Modules\ArchivoClinico\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ArchiveroRes extends JsonResource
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
            "id"                => $this->id,
            "empleado_id"       => $this->empleado_id,
            "digitos_asignados" => implode(",", $this->digitos_asignados->pluck('digito')->toArray()),
            "digitos_id"        => $this->digitos_asignados->pluck('id'),
            "servicios_id"      => $this->servicios->pluck('id'),
            "empleado"          => $this->empleado->FullName,
            "created_at"        => $this->created_at->format('Y-m-d H:i:s'),
            "updated_at"        => $this->updated_at->format('Y-m-d H:i:s'),
        ];
    }
}
