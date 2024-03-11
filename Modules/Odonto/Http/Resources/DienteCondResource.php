<?php

namespace Modules\Odonto\Http\Resources;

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
        $cond->estado = $this->estado;
        return [
            'dienteCondicion_id' => $this->id,
            'evaluacion_id' => $this->evaluacion_id,
            'tratamiento_id' => $this->tratamiento_id,
            'condicion_clave' => $cond->clave,
            'condicion_id' => $cond->id,
            'especial' => $cond->especial,
            'group' => $cond->group,
            'mixed' => $cond->mixed,
            'no_seccion' => $cond->no_seccion,
            'estado' => $this->estado,
            'seccion_clave' => optional($this->seccion)->clave,
            'seccion_nombre' => optional($this->seccion)->nombre,
            'seccion_id' => $cond->no_seccion ? null :  $this->seccion_id,
            'text' => $cond->nombre,
            'texto' => $cond->texto,
            'texto_class' => $cond->texto_class,
            'tiene_estado' => $cond->tiene_estado,
            'getTextClass' => $cond->getTextClass($cond),
            'getClasses' => $cond->getClasses($cond),
        ];
        return parent::toArray($request);
    }
}
