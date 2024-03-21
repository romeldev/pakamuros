<?php

namespace Modules\Common\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;


class EstablecimientoResource extends JsonResource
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
            'IdEstablecimiento' => $this->IdEstablecimiento,
            //'IdTipoServicio' => $this->IdTipoServicio,
            'Codigo' => $this->Codigo,
            'Nombre' => $this->Nombre,
            'IdDistrito' => $this->IdDistrito,
            'IdTipoSubsector' => $this->IdTipoSubsector,
            'IdTipo' => $this->IdTipo,
            'CodigoInstitucion' => $this->odigoInstitucion,
            'CodigoClasificación' => $this->CodigoClasificación,
            'codigoTipo' => $this->CcodigoTipo,

            'CódigoDISA' => $this->CódigoDISA,
            'Dirección' => $this->Dirección,
            'Cnorte' => $this->Cnorte,
            'Ceste' => $this->Ceste,

            'Cota' => $this->Cota,
            'CodigoTipoCat' => $this->CodigoTipoCat,
            'CodigoRedd' => $this->CodigoRedd,
            // 'Estado' => ($this->Estado == null || $this->Estado == 0) ? 0 : 1,
            'Estado' => $this->Estado,

            'CodigoMicrorred' => $this->CodigoMicrorred,
            'Telefono' => $this->Telefono,
            'Horario' => $this->Horario,
            'Tipo' => $this->Tipo,
            'IdProvincia' => $this->distrito->IdProvincia,
            'IdDepartamento' => $this->distrito->provincia->IdDepartamento

            // 'Servicio' => $this->Servicio->Nombre,

            // 'ServiciosSis' => $this->ServiciosSis->map(function($row){
            // return [
            //   'Codigo' => $row->IdServicio,
            //  'Descripcion' => $row->Descripcion,
            // ];
            // }),
        ];
    }
}
