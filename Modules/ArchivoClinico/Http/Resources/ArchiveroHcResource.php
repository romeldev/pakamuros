<?php

namespace Modules\ArchivoClinico\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ArchiveroHcResource extends JsonResource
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
            //'IdArchivero'   => $this->IdArchivero,
            'IdEmpleado'    => $this->IdEmpleado,
            'empleado'      => $this->empleado,
        ];
    }
}
