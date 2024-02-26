<?php

namespace Modules\Common\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AtencionFileResource extends JsonResource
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
            'id'            => $this->id,
            'uuid'          => $this->uuid,
            'IdCuenta'      => $this->IdCuenta,
            'IdPuntoCarga'  => $this->IdPuntoCarga,
            'IdGrupoFile'   => $this->IdGrupoFile,
            'BasePath'      => $this->BasePath,
            'Nombre'        => $this->Nombre,
            'Extension'     => $this->Extension,
            'Fecha'         => $this->created_at->format('d-m-Y H:i'),
            'FullPath'      => $this->BasePath . '/' . $this->uuid . '.' . $this->Extension,
            'Childs'        => [],
            //relaciones
            'Grupo'         => $this->grupo->Nombre ?? 'S/N',
        ];
    }
}
