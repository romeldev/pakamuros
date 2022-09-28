<?php

namespace Modules\ConsultaExterna\Http\Resources\Odonto;

use Illuminate\Http\Resources\Json\JsonResource;

class DienteCondResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        $cond = $this->condicion;
        return [
            'condicion_clave' => $cond->clave,
            'condicion_id' => $cond->id,
            'especial' => $cond->especial,
            'group' => $cond->group,
            'mixed' => $cond->mixed,
            'no_seccion' => $cond->no_seccion,
            'estado' => $this->estado,
            'seccion_clave' => $cond->no_seccion ? null : needle($this->seccion)->clave,
            'seccion_id' => $cond->no_seccion ? null :  $this->seccion_id,
            'texto' => $cond->texto,
            'texto_class' => $cond->texto_class,
            'tiene_estado' => $cond->tiene_estado,
        ];
        return parent::toArray($request);
    }
}
