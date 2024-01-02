<?php

namespace Modules\Common\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class EspecialidadCEResource extends JsonResource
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
            'IdEspecialidadCE'=>$this->IdEspecialidadCE,
            'IdEspecialidad'=>$this->IdEspecialidad,
            'TiempoPromedioAtencion'=>$this->TiempoPromedioAtencion,
            'IdProductoConsulta'=>$this->IdProductoConsulta,
            'IdProductoInterconsulta'=>$this->IdProductoInterconsulta,
            //relaciones
            'CodigoProductoConsulta'=> $this->productoConsulta->Codigo,
            'NombreProductoConsulta'=> $this->productoConsulta->Nombre,
            'CodigoProductoInterconsulta'=> $this->productoInterconsulta->Codigo, 
            'NombreProductoInterconsulta'=> $this->productoInterconsulta->Nombre, 

        ];
    }
}
