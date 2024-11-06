<?php

namespace Modules\Libreria\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class LibFileResource extends JsonResource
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
            'IdFile'        => $this->IdFile,
            'Uuid'          => $this->Uuid,
            'BasePath'      => $this->BasePath,
            'FileName'      => $this->Nombre,
            'Nombre'        => $this->Nombre,
            'Extension'     => $this->Extension,
            'FechaCreacion'         => $this->created_at->format('d-m-Y H:i'),
            'FullPath'      => $this->BasePath . '/' . $this->uuid . '.' . $this->Extension,
            'Etiquetas'     => $this->etiquetas->pluck('Nombre'),
            'EtiquetasId'   => $this->etiquetas->pluck('IdEtiqueta'),
            'Descripcion'   => $this->Descripcion,
            //relaciones
        ];
    }
}
