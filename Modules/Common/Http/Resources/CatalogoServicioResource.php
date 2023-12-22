<?php

namespace Modules\Common\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CatalogoServicioResource extends JsonResource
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
            'IdProducto'=>$this->IdProducto,
            'Codigo'=>$this->Codigo,
            'Nombre'=>$this->Nombre,
           /* 'IdServicioGrupo'=>$this->IdServicioGrupo,
            'IdServicioSubGrupo'=>$this->IdServicioSubGrupo,
            'IdServicioSeccion'=>$this->IdServicioSeccion,
            'IdServicioSubSeccion'=>$this->IdServicioSubSeccion,
            'IdPartida'=>$this->IdPartida,
            'IdCentroCosto'=>$this->IdCentroCosto,
            'CodMINSA'=>$this->CodMINSA,
            'CodMINSAnoActualiza'=>$this->CodMINSAnoActualiza,
            'EsCPT'=>$this->EsCPT,
            'idOpcs'=>$this->IdProducto,
            'NombreMINSA'=>$this->IdProducto,*/
            'codigoSIS'=>$this->IdProducto,
            'NoCubreSIS'=>$this->IdProducto,
            'CodigoCpt'=>$this->IdProducto,
         
        ];
    }
}
