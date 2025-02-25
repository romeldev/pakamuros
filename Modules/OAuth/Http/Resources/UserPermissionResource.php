<?php

namespace Modules\OAuth\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class UserPermissionResource extends JsonResource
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
            'id' => $this->IdListItem,
            'key' => $this->getKey(),
            'actions' => $this->getActions(),
        ];
    }

    public function getKey()
    {
        $key = $this->Grupo->Clave.'.'.$this->Clave;
        return strtoupper($key);
    }

    public function getActions()
    {
        $actions = [];
        if($this->pivot['Agregar'] == '1')      $actions[] = 'C';
        if($this->pivot['Consultar'] == '1')    $actions[] = 'R';
        if($this->pivot['Modificar'] == '1')    $actions[] = 'U';
        if($this->pivot['Eliminar'] == '1')     $actions[] = 'D';
        return $actions;
    }
}
