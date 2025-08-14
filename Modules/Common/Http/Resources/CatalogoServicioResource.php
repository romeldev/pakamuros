<?php

namespace Modules\Common\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CatalogoServicioResource extends JsonResource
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
            'IdProducto' => $this->IdProducto,
            'Codigo' => $this->Codigo,
            'Nombre' => $this->Nombre,
            'IdServicioGrupo' => $this->IdServicioGrupo,
            'IdServicioSubGrupo' => $this->IdServicioSubGrupo,
            'IdServicioSeccion' => $this->IdServicioSeccion,
            'IdServicioSubSeccion' => $this->IdServicioSubSeccion,
            'IdPartida' => $this->IdPartida,
            'IdCentroCosto' => $this->IdCentroCosto,
            'CodMinsa' => $this->CodMINSA,
            'CodMinsaNoActualiza' => $this->CodMINSAnoActualiza,
            'EsCpt' => $this->EsCPT,
            'IdOpcs' => $this->idOpcs,
            'NombreMinsa' => $this->NombreMINSA,
            'IdEstado' => $this->idEstado,
            'CodigoSis' => $this->codigoSIS,
            'NoCubreSis' => $this->NoCubreSIS,
            'CodigoCpt' => $this->CodigoCpt,

            'SubGrupo' => $this->SubGrupo->Descripcion,

            'Precios' => $this->Precios,
            'Puntos' => $this->Puntos->map(function($item){
                return [
                    'IdPuntoCarga' => $item->idPuntoCarga,
                    'IdProducto' => $item->idProducto,
                    'EsPreVenta' => $item->EsPreVenta,
                ];
            }),
            'IdTipoActividad' => $this->IdTipoActividad,
            'CodigoHis' => $this->CodigoHis,
            'IdTipoModalidadRis' => $this->IdTipoModalidadRis
        ];
    }
}
