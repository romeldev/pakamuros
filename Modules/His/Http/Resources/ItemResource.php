<?php

namespace Modules\His\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ItemResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {   
       
        /*return [
            'IdItem' => $this->IdItem,
            'Codigo' => $this->CodigoX,
            'Nombre' => $this->Nombre,
            'Tipo'   => $request->Tipo,
        ];*/
        return [
            //'IdItem' => $this->IdItem,
            'Codigo' => $this->CodigoHis ?? '',
            'Nombre' => $this->ActividadHis->Descripcion,
            'TipoItem'   => $this->ActividadHis->Tipo,
            'TipoAct' => $this->Tabla == 'Diagnosticos' ? 'DX' : 'PRO',
        ];
    }
}
