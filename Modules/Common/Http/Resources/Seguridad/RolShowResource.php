<?php

namespace Modules\Common\Http\Resources\Seguridad;

use Illuminate\Http\Resources\Json\JsonResource;

class RolShowResource extends JsonResource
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
            'IdRol' => $this->IdRol,
            'Nombre' => $this->Nombre,
            'Estado' => $this->Estado,
            'Modulos' => $this->BarItems->map(function($item) {
                return [
                    'IdListItem' => $item->IdListItem,
                    'Descripcion' => $item->Texto,
                    'Modulo' => $item->Grupo->Texto,
                    'Agregar' => $item->pivot->Agregar==1,
                    'Modificar' => $item->pivot->Modificar==1,
                    'Consultar' => $item->pivot->Consultar==1,
                    'Eliminar' => $item->pivot->Eliminar==1,
                ];
            })->sortBy('Modulo')->values(),

            'Reportes' => $this->Reportes->map(function($item) {
                return [
                    'IdReporte' => $item->idReporte,
                    'Descripcion' => $item->Reporte,
                    'Modulo' => $item->MODULO,
                ];
            }),

            'Permisos' => $this->Permisos->map(function($item) {
                return [
                    'IdPermiso' => $item->IdPermiso,
                    'Descripcion' => $item->Descripcion,
                    'Modulo' => $item->Modulo,
                ];
            }),
        ];
    }
}
