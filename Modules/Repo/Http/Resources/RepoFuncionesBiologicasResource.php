<?php

namespace Modules\Repo\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class RepoFuncionesBiologicasResource extends JsonResource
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
            'Id' => $this->Id,
            'Descripcion' => $this->Descripcion,
            'Value' => $this->Value,
            'Multiple' => $this->Multiple,
            'Valores' => $this->Valores->map(function($v){
                return [
                    'value' => $v->Id,
                    'text'  => $v->Descripcion,
                    'categoria'  => $v->Categoria->Descripcion ?? null, 
                ];
            }),
        ];
    }
}
